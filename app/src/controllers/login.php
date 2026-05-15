<?php

require_once __DIR__ . '/../core/validateUser.php';

$view = __DIR__ . '/../views/login.view.php';
$title = 'Login';
$user = $_SESSION['user'] ?? null;

if (!$user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $validUser = $query->getUserByUsername($name);
    if (!$validUser) {
        $errors['username'] = 'Username not found';
    } else {
        $errors = validateLogin($validUser, $password);
    }
    
    if (empty($errors)) {
        $_SESSION['user'] = [
            'id' => $validUser->id,
            'username' => $validUser->username,
            'is_verified' => $validUser->isVerified,
        ];
        header('Location: /');
        exit ;
    }
}

require_once __DIR__ . '/../views/layout.php';
