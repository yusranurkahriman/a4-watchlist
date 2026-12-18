<?php
require_once __DIR__.'/config.php';require_once __DIR__.'/includes/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed');}
verify_csrf();$_SESSION=[];session_regenerate_id(true);flash('Oturum kapatıldı.');header('Location: index.php');exit;
