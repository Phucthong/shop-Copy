<?php
// public/index.php

require_once __DIR__ . '/../app/config/router.php';

$request = $_SERVER['REQUEST_URI'];
$request = strtok($request, '?'); // bỏ query string

if (isset($routes[$request])) {
    $handler = explode('@', $routes[$request]);
    $controllerName = $handler[0];
    $method = $handler[1];

    require_once __DIR__ . '/../app/controllers/' . $controllerName . '.php';
    $controller = new $controllerName();
    $controller->$method();
} else {
    http_response_code(404);
    echo "404 Not Found";
}
