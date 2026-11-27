<?php
namespace App\Core;
final class Request {
 public static function method():string{return strtoupper($_SERVER['REQUEST_METHOD']??'GET');}
 public static function path():string{$p=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH);$base='/campushub/backend/public';if(str_starts_with($p,$base))$p=substr($p,strlen($base));return rtrim($p,'/')?:'/';}
 public static function json():array{$raw=file_get_contents('php://input');$d=$raw?json_decode($raw,true):null;return is_array($d)?$d:[];}
 public static function ip():string{
  if(strtolower((string)getenv('TRUST_PROXIES'))==='true'){
   foreach(array_map('trim',explode(',',(string)($_SERVER['HTTP_X_FORWARDED_FOR']??''))) as $hop){
    if($hop!==''&&filter_var($hop,FILTER_VALIDATE_IP))return $hop;
   }
  }
  $remote=(string)($_SERVER['REMOTE_ADDR']??'');
  return filter_var($remote,FILTER_VALIDATE_IP)?$remote:'0.0.0.0';
 }
 public static function userAgent():string{return substr($_SERVER['HTTP_USER_AGENT']??'',0,500);}
}
