<?php

$router->define([
    '' => __DIR__ . '/../src/controllers/home.php',
    'register' => __DIR__ . '/../src/controllers/register.php',
    'verify' => __DIR__ . '/../src/controllers/verify.php',
    'login' => __DIR__ . '/../src/controllers/login.php',
    'logout' => __DIR__ . '/../src/controllers/logout.php',
    'db' => __DIR__ . '/../src/views/db.view.php',
]);