<?php
require_once __DIR__.'/config.php'; require_once __DIR__.'/includes/functions.php';
$id=(int)($_GET['id']??0); $st=$pdo->prepare("SELECT * FROM contents WHERE id=?"); $st->execute([$id]); $c=$st->fetch();
if(!$c){http_response_code(404);$pageTitle='İçerik bulunamadı';require __DIR__.'/includes/header.php';echo '<h1>İçerik bulunamadı</h1>';require __DIR__.'/includes/footer.php';exit;}
$pageTitle=$c['title']; $rv=$pdo->prepare("SELECT r.*,u.username FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.content_id=? ORDER BY r.created_at DESC");$rv->execute([$id]);$reviews=$rv->fetchAll();
require __DIR__.'/includes/header.php';
?>
<a href="explore.php" class="back-link">← Keşfet Sayfasına Dön</a>
<section class="details-container">
<div class="details-poster"><?php if($c['poster_url']):?><img src="<?=e($c['poster_url'])?>" alt="<?=e($c['title'])?>" onerror="this.style.display='none'"><?php else:?><span>POSTER</span><?php endif;?></div>
<div class="details-info"><h1><?=e($c['title'])?></h1><p><?=e($c['release_year'])?> · <?=$c['content_type']==='film'?'Film':'Dizi'?></p><p><?=e($c['genre'])?></p><p>IMDb: <?=e($c['rating'])?></p><p><?=e($c['description'])?></p>
<?php if(current_user()):?><form method="post" action="watchlist_action.php"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="content_id" value="<?=$id?>"><button>Listeye Ekle</button></form><?php else:?><a class="button-link" href="login.php">Listeye eklemek için giriş yap</a><?php endif;?>
<?php if($c['imdb_url']):?><p><a target="_blank" rel="noopener" href="<?=e($c['imdb_url'])?>">IMDb sayfası</a></p><?php endif;?>
</div></section>
<section class="settings-card"><h2>Yorumlar</h2>
<?php if(current_user()):?><form method="post" action="review_action.php" class="stack-form"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="content_id" value="<?=$id?>"><label>Puan (1-10)</label><input type="number" name="rating" min="1" max="10" required><label>Yorum</label><textarea name="review_text" maxlength="1000" required></textarea><button>Yorum Gönder</button></form><?php else:?><p>Yorum yapmak için giriş yap.</p><?php endif;?>
<?php foreach($reviews as $r):?><article class="review"><strong><?=e($r['username'])?> · <?=e($r['rating'])?>/10</strong><p><?=e($r['review_text'])?></p></article><?php endforeach;?>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
