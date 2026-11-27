<?php
namespace App\Middleware;
use App\Core\Response;
final class RateLimitMiddleware {
 private const LIMIT=10;
 private const WINDOW=60;
 private static ?string $dir=null;
 private static function dir():string{
  if(self::$dir!==null)return self::$dir;
  $candidates=[dirname(__DIR__,2).'/storage/cache/',sys_get_temp_dir().'/campushub-rate-limit/'];
  foreach($candidates as $dir){
   if(!is_dir($dir))@mkdir($dir,0777,true);
   if(is_dir($dir)&&is_writable($dir)){self::$dir=rtrim($dir,'/').'/';return self::$dir;}
  }
  error_log('[rate-limit] no writable cache directory; rate limiting is disabled');
  self::$dir='';
  return '';
 }
 public static function check(string $key,int $limit=self::LIMIT,int $window=self::WINDOW):void{
  $dir=self::dir();
  if($dir===''){error_log('[rate-limit] skipped key='.$key);return;}
  $file=$dir.sha1($key).'.json';
  $now=time();
  $entries=is_file($file)?(json_decode((string)file_get_contents($file),true)?:[]):[];
  $entries=array_values(array_filter($entries,fn($t)=>is_int($t)&&$t>$now-$window));
  if(count($entries)>=$limit){
   $retry=max(1,$window-($now-(int)($entries[0]??$now)));
   header('Retry-After: '.$retry);
   Response::error(429,'Too many requests');
  }
  $entries[]=$now;
  if(@file_put_contents($file,json_encode($entries),LOCK_EX)===false)error_log('[rate-limit] unable to persist counters in '.$file);
 }
}
