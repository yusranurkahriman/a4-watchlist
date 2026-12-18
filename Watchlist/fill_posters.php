<?php
declare(strict_types=1);

/**
 * Eksik posterleri TMDB'den tamamlar.
 * Güvenlik: Yalnızca komut satırından çalıştırılabilir; web üzerinden çalıştırılamaz.
 * Mevcut poster_url değerlerine dokunmaz.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Bu araç yalnızca komut satırından çalıştırılabilir.\n");
}

require_once __DIR__ . '/config.php';

if (!isset($tmdbToken) || trim((string)$tmdbToken) === '') {
    fwrite(STDERR, "HATA: config.php içindeki \$tmdbToken boş. TMDB Read Access Token değerini kontrol et.\n");
    exit(1);
}
if (!function_exists('curl_init')) {
    fwrite(STDERR, "HATA: PHP cURL eklentisi etkin değil. XAMPP php.ini içinden curl eklentisini etkinleştir.\n");
    exit(1);
}

function normalize_title(string $value): string
{
    $value = trim(mb_strtolower($value, 'UTF-8'));
    $converted = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
    if ($converted !== false) {
        $value = $converted;
    }
    return preg_replace('/[^a-z0-9]+/', '', strtolower($value)) ?? '';
}

function tmdb_search(string $endpoint, string $title, ?int $year, string $token): array
{
    $params = [
        'query' => $title,
        'language' => 'tr-TR',
        'include_adult' => 'false',
        'page' => 1,
    ];
    if ($year !== null && $year > 0) {
        $params[$endpoint === 'movie' ? 'primary_release_year' : 'first_air_date_year'] = $year;
    }

    $url = 'https://api.themoviedb.org/3/search/' . $endpoint . '?' . http_build_query($params);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . trim($token),
            'accept: application/json',
        ],
    ]);
    $body = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($body === false || $status < 200 || $status >= 300) {
        throw new RuntimeException('TMDB HTTP ' . $status . ($error ? ': ' . $error : ''));
    }
    $data = json_decode($body, true);
    if (!is_array($data) || !isset($data['results']) || !is_array($data['results'])) {
        throw new RuntimeException('TMDB geçerli bir JSON yanıtı döndürmedi.');
    }
    return $data['results'];
}

function choose_result(array $results, string $title, ?int $year, string $endpoint): ?array
{
    $wanted = normalize_title($title);
    if ($wanted === '') {
        return null;
    }

    $best = null;
    $bestScore = 0.0;
    foreach ($results as $item) {
        if (empty($item['poster_path'])) {
            continue;
        }
        $names = $endpoint === 'movie'
            ? [$item['title'] ?? '', $item['original_title'] ?? '']
            : [$item['name'] ?? '', $item['original_name'] ?? ''];

        $nameScore = 0.0;
        foreach ($names as $name) {
            $candidate = normalize_title((string)$name);
            if ($candidate === $wanted) {
                $nameScore = 1.0;
                break;
            }
            if ($candidate !== '') {
                similar_text($wanted, $candidate, $percent);
                $nameScore = max($nameScore, $percent / 100);
            }
        }

        $date = (string)($item[$endpoint === 'movie' ? 'release_date' : 'first_air_date'] ?? '');
        $candidateYear = preg_match('/^(\d{4})/', $date, $m) ? (int)$m[1] : null;
        $yearMatches = $year === null || $year <= 0 || $candidateYear === $year;

        // Yanlış poster eşleşmesini önlemek için isim benzerliği yüksek olmalı.
        if ($nameScore < 0.88 || !$yearMatches) {
            continue;
        }
        $score = $nameScore + ($yearMatches && $year !== null ? 0.05 : 0.0);
        if ($score > $bestScore) {
            $bestScore = $score;
            $best = $item;
        }
    }
    return $best;
}

$stmt = $pdo->query("SELECT id, title, content_type, release_year FROM contents WHERE poster_url IS NULL OR TRIM(poster_url) = '' ORDER BY id ASC");
$missing = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = count($missing);
$updated = 0;
$skipped = 0;
$errors = 0;

if ($total === 0) {
    echo "Eksik poster bulunamadı. Tüm içeriklerde poster adresi mevcut.\n";
    exit(0);
}

echo "Toplam {$total} eksik poster kontrol edilecek. Mevcut posterler korunacak.\n\n";

$update = $pdo->prepare('UPDATE contents SET poster_url = ? WHERE id = ? AND (poster_url IS NULL OR TRIM(poster_url) = \'\')');

foreach ($missing as $row) {
    $id = (int)$row['id'];
    $title = (string)$row['title'];
    $year = isset($row['release_year']) && (int)$row['release_year'] > 0 ? (int)$row['release_year'] : null;
    $endpoint = ($row['content_type'] ?? '') === 'dizi' ? 'tv' : 'movie';

    try {
        $results = tmdb_search($endpoint, $title, $year, $tmdbToken);
        $match = choose_result($results, $title, $year, $endpoint);

        // Yıl filtresiyle sonuç çıkmadıysa bir kez daha yıl filtresiz ara.
        if ($match === null && $year !== null) {
            $results = tmdb_search($endpoint, $title, null, $tmdbToken);
            $match = choose_result($results, $title, $year, $endpoint);
        }

        if ($match !== null) {
            $posterUrl = 'https://image.tmdb.org/t/p/w500' . $match['poster_path'];
            $update->execute([$posterUrl, $id]);
            if ($update->rowCount() > 0) {
                $updated++;
                echo "[OK] {$title}" . ($year ? " ({$year})" : '') . "\n";
            } else {
                $skipped++;
                echo "[ATLANDI] {$title} — kayıt değişmedi.\n";
            }
        } else {
            $skipped++;
            echo "[BULUNAMADI] {$title}" . ($year ? " ({$year})" : '') . " — yanlış poster eklememek için atlandı.\n";
        }
    } catch (Throwable $e) {
        $errors++;
        echo "[HATA] {$title} — {$e->getMessage()}\n";
        if (str_contains($e->getMessage(), 'HTTP 401')) {
            echo "Token geçersiz görünüyor. config.php içindeki Read Access Token değerini kontrol et.\n";
            break;
        }
    }
    usleep(250000);
}

echo "\nİşlem tamamlandı. Güncellenen: {$updated} | Atlanan: {$skipped} | Hata: {$errors}\n";
echo "İstersen MySQL'de şu sorguyla kontrol edebilirsin: SELECT COUNT(*) FROM contents WHERE poster_url IS NOT NULL AND TRIM(poster_url) <> '';\n";
