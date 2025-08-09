<?php
// public/index.php

require_once __DIR__ . '/../config/router.php';

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = rtrim($requestUri, '/') ?: '/';

if (array_key_exists($requestUri, $routes)) {
    $handler = $routes[$requestUri];
    [$controllerName, $method] = explode('@', $handler);

    $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $controller = new $controllerName();

        if (method_exists($controller, $method)) {
            $controller->$method();
        } else {
            http_response_code(500);
            echo "Phương thức $method không tồn tại trong $controllerName";
        }
    } else {
        http_response_code(500);
        echo "Không tìm thấy file controller: $controllerFile";
    }
} else {
    http_response_code(404);
    echo "404 Not Found - Không tìm thấy đường dẫn: $requestUri";
}
