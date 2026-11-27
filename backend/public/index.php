<?php
declare(strict_types=1);
$root=dirname(__DIR__);
require_once $root.'/app/Core/Env.php';
\App\Core\Env::load($root.'/.env');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>isset($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='' ,'httponly'=>true,'samesite'=>'Strict']);
session_name(getenv('SESSION_NAME')?:'CAMPUSHUB_SESSION');
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
require_once $root.'/vendor/autoload.php';
use App\Core\{Request,Response};
use App\Middleware\CsrfMiddleware;
set_exception_handler(function(Throwable $e){error_log($e->getMessage());if(str_starts_with(Request::path(),'/api/v1'))Response::error($e instanceof RuntimeException&&in_array((int)$e->getCode(),[401,403,404,409,422,429],true)?(int)$e->getCode():500,'An unexpected server error occurred');else {http_response_code(500);echo 'Internal Server Error';}});
try{$method=Request::method();if($method==='OPTIONS'){header('Allow: GET, POST, PUT, PATCH, DELETE, OPTIONS');Response::ok(null,'CORS preflight');}$path=Request::path();if(!str_starts_with($path,'/api/v1'))Response::error(404,'Endpoint not found');$path=substr($path,7);CsrfMiddleware::ensure();$router=require $root.'/routes/api.php';$router->dispatch($method,$path);}catch(Throwable $e){Response::error(500,'Unable to process request');}
