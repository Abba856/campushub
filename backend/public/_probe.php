<?php
require __DIR__.'/../vendor/autoload.php';
use App\Middleware\RateLimitMiddleware;
header('Content-Type: text/plain');
echo "open_basedir=".var_export(ini_get('open_basedir'),true)."\n";
echo "sys_temp_dir=".sys_get_temp_dir()."\n";
echo "cache_writable=".var_export(is_writable(__DIR__.'/../storage/cache'),true)."\n";
echo "cache_realpath=".realpath(__DIR__.'/../storage/cache')."\n";
$r=new ReflectionClass(RateLimitMiddleware::class);
$m=$r->getMethod('dir');$m->setAccessible(true);
echo "dir()=".$m->invoke(null)."\n";
RateLimitMiddleware::check('probe:test',3,300);
echo "first check passed\n";
$files=glob($m->invoke(null).'*.json');
echo "files=".json_encode($files)."\n";
