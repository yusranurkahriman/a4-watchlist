<?php
require_once __DIR__.'/config.php';require_once __DIR__.'/includes/functions.php';require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();
$name=trim($_POST['username']??'');$bio=trim($_POST['bio']??'');
if(mb_strlen($name)<3||mb_strlen($name)>40||mb_strlen($bio)>500){flash('Kullanıcı adı veya biyografi uzunluğu geçersiz.','error');header('Location: profile.php');exit;}
$avatar=null;
if(!empty($_FILES['avatar']['name'])){
 $f=$_FILES['avatar'];if($f['error']!==UPLOAD_ERR_OK||$f['size']>1048576){flash('Fotoğraf yüklenemedi veya 1 MB sınırını aştı.','error');header('Location: profile.php');exit;}
 $fi=new finfo(FILEINFO_MIME_TYPE);$mime=$fi->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
 if(!$ext){flash('Yalnızca JPG, PNG veya WebP yükleyebilirsin.','error');header('Location: profile.php');exit;}
 $filename=bin2hex(random_bytes(12)).'.'.$ext;$dest=__DIR__.'/uploads/'.$filename;
 if(!move_uploaded_file($f['tmp_name'],$dest)){flash('Dosya kaydedilemedi.','error');header('Location: profile.php');exit;}
 $avatar='uploads/'.$filename;
}
if($avatar){$s=$pdo->prepare("UPDATE users SET username=?,bio=?,avatar_path=? WHERE id=?");$s->execute([$name,$bio,$avatar,current_user()['id']]);}
else{$s=$pdo->prepare("UPDATE users SET username=?,bio=? WHERE id=?");$s->execute([$name,$bio,current_user()['id']]);}
$_SESSION['user']['username']=$name;flash('Profil güncellendi.');header('Location: profile.php');exit;
