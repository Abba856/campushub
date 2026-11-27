<?php
namespace App\Services;
use App\Core\Database;
final class NotificationService {
 private static function encode(?array $data):?string{return $data===null?null:json_encode($data,JSON_UNESCAPED_SLASHES);}
 public static function push(?int $institutionId,int $userId,string $type,string $title,string $message='',?array $data=null,int $actorId=0):void{
  if($userId<=0)return;
  if($actorId>0&&$actorId===$userId)return;
  try{$st=Database::conn()->prepare('INSERT INTO notifications(institution_id,user_id,type,title,message,data) VALUES(?,?,?,?,?,?)');$st->execute([$institutionId,$userId,$type,$title,$message,self::encode($data)]);}catch(\Throwable $e){error_log('[notification] '.$e->getMessage());}
 }
 public static function pushToInstitution(int $institutionId,int $actorId,string $type,string $title,string $message='',?array $data=null,int $limit=5000):void{
  $limit=max(1,min(10000,$limit));
  try{$st=Database::conn()->prepare('INSERT INTO notifications(institution_id,user_id,type,title,message,data,created_at) SELECT institution_id,id,?,?,?,?,NOW() FROM users WHERE institution_id=? AND status="active" AND id<>? LIMIT '.$limit);$st->execute([$type,$title,$message,self::encode($data),$institutionId,$actorId]);}catch(\Throwable $e){error_log('[notification-fanout] '.$e->getMessage());}
 }
}
