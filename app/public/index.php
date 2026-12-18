<?php
session_start();

require_once __DIR__ . '/../src/core/bootstrap.php';

$uri = trim($_SERVER['REQUEST_URI'], '/');

$router = Router::load(__DIR__ . '/../src/routes.php');

$user = $_SESSION['user'] ?? null;

try {
    require_once $router->direct($uri);
} catch (RouteNotFoundException $e) {
    require_once __DIR__ . '/../src/controllers/404.php';
}
