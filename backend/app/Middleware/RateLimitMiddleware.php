<?php
namespace App\Middleware;
use App\Core\Response;
final class RateLimitMiddleware {private const LIMIT=10;private const WINDOW=60;public static function check(string $key):void{$cache=dirname(__DIR__,2).'/storage/cache/';@mkdir($cache,0700,true);$file=$cache.sha1($key).'.json';$now=time();$entries=is_file($file)?(json_decode(file_get_contents($file),true)?:[]):[];$entries=array_values(array_filter($entries,fn($t)=>$t>$now-self::WINDOW));if(count($entries)>=self::LIMIT){Response::error(429,'Too many requests');}$entries[]=$now;file_put_contents($file,json_encode($entries),LOCK_EX);}}
