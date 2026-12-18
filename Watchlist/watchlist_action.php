<?php
require_once __DIR__.'/config.php';require_once __DIR__.'/includes/functions.php';require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
verify_csrf();$uid=current_user()['id'];
if(isset($_POST['update_status'])||isset($_POST['delete_item'])){
 $wid=(int)($_POST['watch_id']??0);
 if(isset($_POST['delete_item'])){$s=$pdo->prepare("DELETE FROM watchlist WHERE id=? AND user_id=?");$s->execute([$wid,$uid]);flash('İçerik listeden silindi.');}
 else{$status=$_POST['status']??'planned';if(!in_array($status,['planned','watching','completed','dropped'],true))$status='planned';$s=$pdo->prepare("UPDATE watchlist SET status=? WHERE id=? AND user_id=?");$s->execute([$status,$wid,$uid]);flash('Liste durumu güncellendi.');}
 header('Location: watchlist.php');exit;
}
$cid=(int)($_POST['content_id']??0);
try{$s=$pdo->prepare("INSERT INTO watchlist(user_id,content_id) VALUES(?,?)");$s->execute([$uid,$cid]);flash('İçerik izleme listene eklendi.');}
catch(PDOException $e){if($e->getCode()==='23000')flash('Bu içerik zaten listende.','error');else{error_log($e->getMessage());flash('İçerik eklenemedi.','error');}}
header('Location: '.($_SERVER['HTTP_REFERER']??'watchlist.php'));exit;
