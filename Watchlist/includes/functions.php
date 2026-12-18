
<?php


function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Form süresi doldu. Geri dönüp tekrar deneyin.');
    }
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Bu sayfaya yalnızca yöneticiler erişebilir.');
    }
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type,
    ];
}

function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="flash ' . e($f['type'] ?? 'success') . '">' . e($f['message'] ?? '') . '</div>';
    }
}

function content_card(array $c, bool $showAdd = true): void
{
    $id = (int)($c['id'] ?? 0);
    $title = (string)($c['title'] ?? 'İsimsiz içerik');
    $year = $c['release_year'] ?? '';
    $type = (string)($c['content_type'] ?? 'film');
    $poster = (string)($c['poster_url'] ?? '');

    static $watchlistIds = null;

    if ($watchlistIds === null) {
        $watchlistIds = [];
        $user = current_user();

        if ($user !== null && isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
            $stmt = $GLOBALS['pdo']->prepare(
                'SELECT content_id FROM watchlist WHERE user_id = ?'
            );
            $stmt->execute([(int)$user['id']]);
            $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $watchlistIds = array_fill_keys(array_map('intval', $ids), true);
        }
    }

    $isAdded = isset($watchlistIds[$id]);
    ?>
    <article class="movie-card">
        <a class="poster-link"
           href="details.php?id=<?= $id ?>"
           data-tmdb-title="<?= e($title) ?>"
           data-content-type="<?= e($type) ?>">
            <?php if ($poster !== ''): ?>
                <img src="<?= e($poster) ?>"
                     alt="<?= e($title) ?> posteri"
                     loading="lazy"
                     onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                <span class="poster-placeholder" hidden>POSTER</span>
            <?php else: ?>
                <span class="poster-placeholder">POSTER</span>
            <?php endif; ?>
        </a>

        <h3><a href="details.php?id=<?= $id ?>"><?= e($title) ?></a></h3>
        <p><?= e($year) ?> · <?= $type === 'film' ? 'Film' : 'Dizi' ?></p>
        <p><?= e($c['genre'] ?? '') ?></p>
        <p>IMDb: <?= e($c['rating'] ?? '—') ?></p>

        <?php if ($showAdd): ?>
            <?php if (current_user() !== null): ?>
                <?php if ($isAdded): ?>
                    <button type="button"
                            disabled
                            aria-label="İzleme listene eklendi"
                            style="width:100%;margin-top:10px;background:#23864b;color:#fff;cursor:default;opacity:1">
                        ✓ Eklendi
                    </button>
                <?php else: ?>
                    <form method="post" action="watchlist_action.php">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="content_id" value="<?= $id ?>">
                        <button type="submit">Listeye Ekle</button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <a class="button-link" href="login.php">Listeye eklemek için giriş yap</a>
            <?php endif; ?>
        <?php endif; ?>
    </article>
    <?php
}

function page_title(string $title): void
{
    $GLOBALS['pageTitle'] = $title;
}
