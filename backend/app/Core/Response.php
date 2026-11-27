<?php
namespace App\Core;
final class Response {
 public static function json($status,array $payload):void { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); echo json_encode($payload,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); exit; }
 public static function ok($data=[],$message='Request completed successfully',$meta=null):void { self::json(200,['success'=>true,'message'=>$message,'data'=>$data,'meta'=>$meta]); }
 public static function created($data=[],$message='Resource created'):void { self::json(201,['success'=>true,'message'=>$message,'data'=>$data,'meta'=>null]); }
 public static function error($status,$message,$errors=[]):void { self::json($status,['success'=>false,'message'=>$message,'errors'=>$errors]); }
}
