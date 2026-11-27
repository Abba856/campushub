<?php
namespace App\Middleware;
use App\Services\AuthService;use App\Core\Response;
final class AuthMiddleware {public static function require():array{try{return AuthService::requireAuth();}catch(\RuntimeException $e){Response::error((int)$e->getCode(),$e->getCode()===401?'Authentication required':'Account access denied');}return [];}}
