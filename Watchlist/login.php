<?php
require_once __DIR__.'/config.php'; require_once __DIR__.'/includes/functions.php';
$pageTitle='Giriş Yap';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=trim($_POST['email']??'');$pass=$_POST['password']??'';$s=$pdo->prepare("SELECT id,username,email,password_hash,role FROM users WHERE email=?");$s->execute([$email]);$u=$s->fetch();
if($u&&password_verify($pass,$u['password_hash'])){session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'username'=>$u['username'],'email'=>$u['email'],'role'=>$u['role']];header('Location: index.php');exit;} $error='E-posta veya şifre hatalı.';}
require __DIR__.'/includes/header.php';?>
<section class="auth-wrapper"><div class="auth-card"><h1>Tekrar Hoş Geldin</h1><p>Hesabına giriş yap.</p><?php if($error):?><div class="flash error"><?=e($error)?></div><?php endif;?>
<form method="post" class="stack-form"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>E-posta</label><input type="email" name="email" required><label>Şifre</label><input type="password" name="password" required><button>Giriş Yap</button></form><p class="auth-link">Hesabın yok mu? <a href="register.php">Kayıt Ol</a></p></div></section>
<?php require __DIR__.'/includes/footer.php';?>
