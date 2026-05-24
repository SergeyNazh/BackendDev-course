<?php
session_start();

spl_autoload_register(function (string $className) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

$publicRoutes = ["login", "logout"];
$route = $_GET['route'] ?? '';

if (!in_array($route, $publicRoutes) && empty($_SESSION['user_id'])) {
    header("Location: http://localhost/Kursach/login");
    exit();
}

$routes = require __DIR__ . '/routes.php';

$isRouteFound = false;

foreach ($routes as $pattern => $callInfo) {
    if (preg_match($pattern, $route, $matches)) {
        $isRouteFound = true;
        break;
    }
}

if (!$isRouteFound) {
    http_response_code(404);
    echo "Страница не найдена";
    exit;
}

unset($matches[0]);

$controllerName = $callInfo[0];
$actionName     = $callInfo[1];

$controller = new $controllerName();
$controller->$actionName(...$matches);