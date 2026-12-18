<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/includes/functions.php';
$pageTitle='Ana Sayfa';
$popular=$pdo->query("SELECT * FROM contents ORDER BY rating DESC, title LIMIT 8")->fetchAll();
$series=$pdo->query("SELECT * FROM contents WHERE content_type='dizi' ORDER BY rating DESC LIMIT 8")->fetchAll();
require __DIR__.'/includes/header.php';
?>
<section class="welcome-section">
<h1>Ne İzlemek İstersin?</h1>
<p>Yeni filmler keşfet, dizilerini takip et ve kendi izleme listeni oluştur.</p>
<a href="explore.php" class="explore-button">Keşfetmeye Başla</a>
</section>
<section class="content-section" id="popular"><h2>Popüler İçerikler</h2><div class="movie-grid">
<?php foreach($popular as $c) content_card($c); ?>
</div></section>
<section class="content-section" id="series"><h2>Popüler Diziler</h2><div class="movie-grid">
<?php foreach($series as $c) content_card($c); ?>
</div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
