<?php
require_once __DIR__.'/config.php';require_once __DIR__.'/includes/functions.php';require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();
$cid=(int)($_POST['content_id']??0);$rating=(int)($_POST['rating']??0);$body=trim($_POST['review_text']??'');
if($rating<1||$rating>10||$body===''||mb_strlen($body)>1000){flash('Puan 1-10 arasında olmalı; yorum 1-1000 karakter olmalı.','error');}
else{$s=$pdo->prepare("INSERT INTO reviews(user_id,content_id,rating,review_text) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating),review_text=VALUES(review_text),created_at=CURRENT_TIMESTAMP");$s->execute([current_user()['id'],$cid,$rating,$body]);flash('Yorumun kaydedildi.');}
header('Location: details.php?id='.$cid);exit;
