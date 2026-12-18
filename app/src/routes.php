<?php

$router->define([
    '' => __DIR__ . '/controllers/home.php',
    'register' => __DIR__ . '/controllers/register.php',
    'verify' => __DIR__ . '/controllers/verify.php',
    'create' => __DIR__ . '/controllers/create.php',
    'login' => __DIR__ . '/controllers/login.php',
    'logout' => __DIR__ . '/controllers/logout.php',
    'settings' => __DIR__ . '/controllers/settings.php',
    'recover' => __DIR__ . '/controllers/recover.php',
    'post' => __DIR__ . '/controllers/post.php',
]);
