
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Watchlist';
$user = current_user();
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($pageTitle)?> | Watchlist</title>

<script>
(function () {
    try {
        const position = sessionStorage.getItem('watchlistScrollPosition');

        if (position !== null) {
            document.documentElement.style.scrollBehavior = 'auto';
            window.scrollTo(0, Number(position));
        }
    } catch (error) {
        // Oturum depolaması kullanılamazsa sayfa normal açılır.
    }
})();
</script>

<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/app.js" defer></script>
</head>
<body>
<aside class="sidebar">
  <a class="logo" href="index.php">WATCHLIST</a>
  <nav class="sidebar-nav">
    <h3>MENÜ</h3>
    <a href="index.php">Ana Sayfa</a>
    <a href="explore.php">Keşfet</a>
    <a href="explore.php?type=film">Popüler Filmler</a>
    <a href="explore.php?type=dizi">Diziler</a>
    <a href="watchlist.php">İzleme Listem</a>
    <h3>HESAP</h3>
    <?php if ($user): ?>
      <a href="profile.php">Profilim (<?=e($user['username'])?>)</a>
      <a href="settings.php">Ayarlar</a>
      <?php if ($user['role'] === 'admin'): ?>
        <a href="admin.php">Yönetim</a>
      <?php endif; ?>
      <form method="post" action="logout.php" class="nav-logout">
        <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
        <button type="submit" class="link-button">Çıkış Yap</button>
      </form>
    <?php else: ?>
      <a href="login.php">Giriş Yap</a>
      <a href="register.php">Kayıt Ol</a>
    <?php endif; ?>
  </nav>
</aside>

<div class="main-container">
<header class="topbar">
  <form class="search-box" action="explore.php" method="get">
    <input name="q" type="search" placeholder="Film veya dizi ara..." value="<?=e($_GET['q'] ?? '')?>">
    <button type="submit">Ara</button>
  </form>
  <div class="user-area">
    <?=$user ? 'Merhaba, '.e($user['username']) : '<a href="login.php">Giriş Yap</a>'?>
  </div>
</header>

<main>
<?php show_flash(); ?>
