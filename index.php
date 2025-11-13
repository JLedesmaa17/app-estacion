<?php
// index.php - Front controller
session_start();
require_once __DIR__ . '/env.php';

// Normalizar path
$base = defined('APP_BASE') ? APP_BASE : '/';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Quitar base si corresponde
if ($base !== '/' && strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base) - 1);
}

$segments = array_values(array_filter(explode('/', $uri)));
$page = $segments[0] ?? 'landing';

switch ($page) {
    case '':
    case 'landing':
        require __DIR__ . '/views/landing.php';
        break;
    case 'panel':
        require __DIR__ . '/controllers/StationsController.php';
        $controller = new StationsController();
        $controller->panel();
        break;
    case 'detalle':
        $id = $segments[1] ?? null;
        require __DIR__ . '/controllers/StationsController.php';
        $controller = new StationsController();
        $controller->detalle($id);
        break;
    default:
        http_response_code(404);
        echo "404 - Página no encontrada";
}
