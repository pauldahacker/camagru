<?php
session_start();

$query = require_once __DIR__ . '/../src/core/bootstrap.php';

$uri = trim($_SERVER['REQUEST_URI'], '/');

$router = Router::load('routes.php');

$user = $_SESSION['user'] ?? null;

require_once $router->direct($uri);
