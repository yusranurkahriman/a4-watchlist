<?php
require_once __DIR__.'/../config.php';
header('Content-Type: application/json; charset=utf-8');
$q=trim((string)($_GET['query']??''));$type=$_GET['type']??'multi';
if($q===''||mb_strlen($q)>100){http_response_code(400);echo json_encode(['error'=>'Geçerli bir arama girin.']);exit;}
if(!in_array($type,['movie','tv','multi'],true))$type='multi';
if($tmdbToken===''){http_response_code(503);echo json_encode(['error'=>'TMDB anahtarı config.php dosyasına eklenmemiş.']);exit;}
$url='https://api.themoviedb.org/3/search/'.$type.'?query='.rawurlencode($q).'&language=tr-TR&page=1';
$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>12,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$tmdbToken,'accept: application/json']]);$body=curl_exec($ch);$code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
http_response_code($code?:502);echo $body?:json_encode(['error'=>'TMDB yanıt vermedi.']);
