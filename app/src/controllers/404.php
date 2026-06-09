<?php

$view = __DIR__ . '/../views/404.view.php';
$title = '404 Not Found';

http_response_code(404);

require_once __DIR__ . '/../views/layout.php';
