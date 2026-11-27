<?php
namespace App\Core;
use PDO;
final class Database {private static ?PDO $pdo=null;public static function conn():PDO{if(self::$pdo)return self::$pdo;$host=getenv('DB_HOST')?:'localhost';$port=getenv('DB_PORT')?:'3306';$db=getenv('DB_DATABASE')?:'campushub';$dsn="mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";self::$pdo=new PDO($dsn,getenv('DB_USERNAME')?:'root',getenv('DB_PASSWORD')?:'',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);return self::$pdo;}}
