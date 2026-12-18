<?php
require_once __DIR__.'/config.php';require_once __DIR__.'/includes/functions.php';require_login();$pageTitle='Profilim';$uid=current_user()['id'];
$s=$pdo->prepare("SELECT username,email,bio,avatar_path,created_at FROM users WHERE id=?");$s->execute([$uid]);$u=$s->fetch();
$a=$pdo->prepare("SELECT COUNT(*) FROM watchlist WHERE user_id=?");$a->execute([$uid]);$wc=$a->fetchColumn();
$b=$pdo->prepare("SELECT COUNT(*) FROM reviews WHERE user_id=?");$b->execute([$uid]);$rc=$b->fetchColumn();
require __DIR__.'/includes/header.php';?>
<section class="profile-hero"><?php if($u['avatar_path']):?><img class="avatar-img" src="<?=e($u['avatar_path'])?>" alt="Profil fotoğrafı"><?php else:?><div class="avatar-circle"><?=e(mb_substr($u['username'],0,1))?></div><?php endif;?><div><span class="eyebrow">WATCHLIST ÜYESİ</span><h1><?=e($u['username'])?></h1><p><?=e($u['email'])?></p><p><?=e($u['bio'])?></p></div></section>
<section class="stats-grid"><article class="detail-stat"><span>İZLEME LİSTESİ</span><strong><?=$wc?></strong></article><article class="detail-stat"><span>YORUMLAR</span><strong><?=$rc?></strong></article><article class="detail-stat"><span>ÜYELİK</span><strong><?=e(date('d.m.Y',strtotime($u['created_at'])))?></strong></article></section>
<section class="settings-card"><h2>Profil Bilgilerini Düzenle</h2><form method="post" action="profile_action.php" enctype="multipart/form-data" class="stack-form"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Kullanıcı adı</label><input name="username" minlength="3" maxlength="40" required value="<?=e($u['username'])?>"><label>Biyografi</label><textarea name="bio" maxlength="500"><?=e($u['bio'])?></textarea><label>Profil fotoğrafı (JPG, PNG veya WebP; en fazla 1 MB)</label><input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp"><button>Kaydet</button></form></section>
<?php require __DIR__.'/includes/footer.php';?>
