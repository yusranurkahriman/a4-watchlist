<?php
require_once __DIR__.'/config.php'; require_once __DIR__.'/includes/functions.php';
$pageTitle='Kayıt Ol'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['username']??'');$email=trim($_POST['email']??'');$pass=$_POST['password']??'';$confirm=$_POST['confirm_password']??'';
if(mb_strlen($name)<3||mb_strlen($name)>40)$error='Kullanıcı adı 3-40 karakter olmalı.';
elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))$error='Geçerli bir e-posta gir.';
elseif(strlen($pass)<8)$error='Şifre en az 8 karakter olmalı.';
elseif($pass!==$confirm)$error='Şifreler eşleşmiyor.';
else{try{$s=$pdo->prepare("INSERT INTO users(username,email,password_hash) VALUES(?,?,?)");$s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);flash('Hesabın oluşturuldu. Giriş yapabilirsin.');header('Location: login.php');exit;}catch(PDOException $e){$error=$e->getCode()==='23000'?'Bu e-posta zaten kayıtlı.':'Kayıt sırasında hata oluştu.';}}
}
require __DIR__.'/includes/header.php';?>
<section class="auth-wrapper"><div class="auth-card"><h1>Hesap Oluştur</h1><p>Watchlist dünyasına katıl!</p><?php if($error):?><div class="flash error"><?=e($error)?></div><?php endif;?>
<form method="post" class="stack-form" id="registerForm"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Kullanıcı Adı</label><input name="username" required minlength="3" maxlength="40" value="<?=e($_POST['username']??'')?>">
<label>E-posta</label><input type="email" name="email" required value="<?=e($_POST['email']??'')?>">
<label>Şifre</label><input type="password" name="password" required minlength="8">
<label>Şifre Tekrar</label><input type="password" name="confirm_password" required minlength="8">
<button type="submit">Kayıt Ol</button></form><p class="auth-link">Zaten hesabın var mı? <a href="login.php">Giriş Yap</a></p></div></section>
<?php require __DIR__.'/includes/footer.php';?>
