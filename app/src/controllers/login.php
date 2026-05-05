<?php

require __DIR__ . '/../core/validateUser.php';

$user = $_SESSION['user'] ?? null;

if (!$user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $errors = validateLogin($name, $password, $query);
    if (empty($errors)) {
        $_SESSION['user'] = [
            'username' => $name,
        ];
        header('Location: /');
        exit ;
    }
}

require __DIR__ . '/../views/login.view.php';
