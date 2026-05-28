<?php

$view = __DIR__ . '/../views/settings.view.php';
$title = 'Settings';
$user = $_SESSION['user'] ?? null;
$error = '';

require_once __DIR__ . '/../views/layout.php';