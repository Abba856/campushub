<?php
namespace App\Middleware;
use App\Core\Response;use App\Core\Request;
final class CsrfMiddleware {public static function ensure():void{if(!in_array(Request::method(),['POST','PUT','PATCH','DELETE'],true))return;if(isset($_SESSION['csrf_token'])&&hash_equals($_SESSION['csrf_token'],$_SERVER['HTTP_X_CSRF_TOKEN']??''))return;Response::error(419,'CSRF token missing or invalid');}}
