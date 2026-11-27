<?php
namespace App\Middleware;
use App\Core\Response;
use App\Core\Request;
final class CsrfMiddleware {
 public static function ensure():void{
  if(!in_array(Request::method(),['POST','PUT','PATCH','DELETE'],true))return;
  $path=Request::path();
  $public=['/api/v1/auth/register','/api/v1/auth/login','/api/v1/auth/forgot-password','/api/v1/auth/reset-password','/api/v1/auth/verify-email'];
  if(in_array($path,$public,true))return;
  if(empty($_SESSION['user_id']))return;
  $sent=$_SERVER['HTTP_X_CSRF_TOKEN']??'';
  if($sent!==''&&isset($_SESSION['csrf_token'])&&hash_equals((string)$_SESSION['csrf_token'],$sent))return;
  Response::error(419,'CSRF token missing or invalid');
 }
}
