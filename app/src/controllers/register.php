<?php

require __DIR__ . '/../core/validateUser.php';

$user = $_SESSION['user'] ?? null;

if (!$user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['mail'] ?? '';
    $name = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $is_verified = false; // Set to false until the user verifies their email
    $errors = validateNewUser($email, $name, $password, $query);
    if (empty($errors)) {
        $query->insert($email, $name, password_hash($password, PASSWORD_DEFAULT), $is_verified);
        header('Location: /db');
        exit ;
    }
}

require __DIR__ . '/../views/register.view.php';