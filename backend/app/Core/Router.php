<?php
namespace App\Core;
final class Router {private array $routes=[];public function add(string $method,string $pattern,callable $handler):void{$this->routes[]=[strtoupper($method),$pattern,$handler];}public function dispatch(string $method,string $path):void{foreach($this->routes as [$m,$pattern,$handler]){if($m!==$method)continue;$regex='#^'.preg_replace('#\{([^/]+)\}#','([^/]+)',rtrim('/api/v1'.$pattern,'/')).'$#';if(preg_match($regex,$path,$matches)){array_shift($matches);call_user_func_array($handler,$matches);return;}}Response::error(404,'Endpoint not found');}}
