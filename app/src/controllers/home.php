<?php

// Pass the logged-in user to the home page, if there is one.
$user = $_SESSION['user'] ?? null;

require __DIR__ . '/../views/home.view.php';