<?php
require_once __DIR__.'/config.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){echo '<form method="post"><p>İlk admin hesabını oluştur.</p><input name="username" placeholder="Kullanıcı adı" required><input name="email" type="email" placeholder="E-posta" required><input name="password" type="password" minlength="8" placeholder="En az 8 karakter" required><button>Admin oluştur</button></form>';exit;}
$name=trim($_POST['username']??'');$email=trim($_POST['email']??'');$pass=$_POST['password']??'';
if(mb_strlen($name)<3||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8)exit('Bilgiler geçersiz.');
$s=$pdo->prepare("INSERT INTO users(username,email,password_hash,role) VALUES(?,?,?,'admin')");$s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
echo 'Admin oluşturuldu. Güvenlik için setup_admin.php dosyasını hemen sil.';
