<?php

$router->define([
    '' => __DIR__ . '/../src/controllers/home.php',
    'register' => __DIR__ . '/../src/controllers/register.php',
    'verify' => __DIR__ . '/../src/controllers/verify.php',
    'create' => __DIR__ . '/../src/controllers/create.php',
    'login' => __DIR__ . '/../src/controllers/login.php',
    'logout' => __DIR__ . '/../src/controllers/logout.php',
    'settings' => __DIR__ . '/../src/controllers/settings.php',
    'recover' => __DIR__ . '/../src/controllers/recover.php',
    'post' => __DIR__ . '/../src/controllers/post.php',
]);
