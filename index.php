<?php
    spl_autoload_register(function (string $className) {
        $file = __DIR__ . '/' . str_replace('\\', '/', $className) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    });

    $route = $_GET["route"] ?? "";
    $routes = require __DIR__ . '\\routes.php';

    $isRouteFound = false;

    foreach ($routes as $pattern => $callInfo) {
        preg_match($pattern, $route, $matches);
        if (!empty($matches)) {
            $isRouteFound = true;
            break;
        }
    }

    if (!$isRouteFound) {
        echo "Страница не найдена";
        return;
    }

    unset($matches[0]);

    $controllerName = $callInfo[0];
    $actionName = $callInfo[1];

    $controller = new $controllerName();
    $controller->$actionName(...$matches);
?>