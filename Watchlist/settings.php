<?php
require_once __DIR__.'/config.php';require_once __DIR__.'/includes/functions.php';require_login();$pageTitle='Ayarlar';require __DIR__.'/includes/header.php';?>
<section class="welcome-section"><h1>Hesap Ayarları</h1><p>Watchlist hesabını yönet.</p></section>
<section class="settings-card"><h2>Hesap</h2><p>Profil bilgilerini güncellemek için profil sayfasını kullan.</p><a class="button-link" href="profile.php">Profili Düzenle</a></section>
<section class="settings-card"><h2>Oturum</h2><form method="post" action="logout.php"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><button class="danger-button">Çıkış Yap</button></form></section>
<?php require __DIR__.'/includes/footer.php';?>
