<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/includes/functions.php';
$pageTitle='Keşfet';
$q=trim((string)($_GET['q']??'')); $type=(string)($_GET['type']??'');
$sql="SELECT * FROM contents WHERE 1=1"; $params=[];
if ($q!=='') {$sql.=" AND (title LIKE ? OR genre LIKE ?)"; $params[]="%$q%"; $params[]="%$q%";}
if (in_array($type,['film','dizi'],true)) {$sql.=" AND content_type=?"; $params[]=$type;}
$sql.=" ORDER BY rating DESC, title";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $contents=$stmt->fetchAll();
require __DIR__.'/includes/header.php';
?>
<section class="welcome-section"><h1>İçerikleri Keşfet</h1><p>200 film ve dizi arasından kendine uygun olanı bul.</p></section>
<section class="content-section">
<h2>Filtreleme</h2>
<form class="filter-area" method="get">
<input name="q" value="<?=e($q)?>" placeholder="İçerik adı veya tür ara...">
<select name="type"><option value="">Tüm içerikler</option><option value="film" <?=$type==='film'?'selected':''?>>Filmler</option><option value="dizi" <?=$type==='dizi'?'selected':''?>>Diziler</option></select>
<button type="submit">Filtrele</button><a class="button-link" href="explore.php">Temizle</a>
</form>
<p class="result-count"><?=count($contents)?> içerik bulundu.</p>
<div class="movie-grid"><?php foreach($contents as $c) content_card($c); ?></div>
<?php if (!$contents): ?><p>Aramana uygun içerik bulunamadı.</p><?php endif; ?>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
