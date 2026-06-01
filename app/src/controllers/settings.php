<?php

$view = __DIR__ . '/../views/settings.view.php';
$title = 'Settings';
$error = '';

if (!$user) {
    $error = 'You must be logged in to access this page.';
}

require_once __DIR__ . '/../views/layout.php';
