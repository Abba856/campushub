<?php
namespace App\Controllers;
use App\Core\{Controller,Database,Response};use App\Services\AuthService;
use PDO;
final class NotificationController extends Controller {
 private function auth():array{try{return AuthService::requireAuth();}catch(\RuntimeException $e){Response::error((int)$e->getCode(),'Authentication required');return [];}}
 public function index():void{$u=$this->auth();$page=max(1,(int)($_GET['page']??1));$limit=min(100,max(1,(int)($_GET['limit']??20)));$off=($page-1)*$limit;$st=Database::conn()->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT ? OFFSET ?');$st->bindValue(1,$u['id'],PDO::PARAM_INT);$st->bindValue(2,$limit,PDO::PARAM_INT);$st->bindValue(3,$off,PDO::PARAM_INT);$st->execute();Response::ok($st->fetchAll(),'Notifications retrieved',['page'=>$page,'limit'=>$limit]);}
 public function unreadCount():void{$u=$this->auth();$st=Database::conn()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0');$st->execute([$u['id']]);Response::ok(['count'=>(int)$st->fetchColumn()],'Unread count retrieved');}
 public function read(string $id):void{$u=$this->auth();$st=Database::conn()->prepare('UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?');$st->execute([(int)$id,$u['id']]);Response::ok(null,'Notification marked read');}
 public function readAll():void{$u=$this->auth();$db=Database::conn();$db->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([$u['id']]);Response::ok(null,'All notifications marked read');}
 public function delete(string $id):void{$u=$this->auth();$st=Database::conn()->prepare('DELETE FROM notifications WHERE id=? AND user_id=?');$st->execute([(int)$id,$u['id']]);$st->rowCount()?Response::ok(null,'Notification deleted'):Response::error(404,'Notification not found');}
}
