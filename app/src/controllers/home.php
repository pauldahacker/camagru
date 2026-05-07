<?php

$view = __DIR__ . '/../views/home.view.php';
$title = 'Home';

// Pass the logged-in user to the home page, if there is one.
$user = $_SESSION['user'] ?? null;

require_once __DIR__ . '/../views/layout.php';
