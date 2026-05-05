<?php

require __DIR__ . '/../core/validateUser.php';

$user = $_SESSION['user'] ?? null;

if (!$user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['mail'] ?? '';
    $name = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $verification_code = md5(uniqid(rand(), true));
    $errors = validateNewUser($email, $name, $password, $query);
    if (empty($errors)) {
        $query->insert($email, $name, password_hash($password, PASSWORD_DEFAULT), $verification_code);
        
        // For development: log the verification link to stderr so you can copy it
        $verify_link = "http://localhost:8080/verify?code=$verification_code";
        error_log("Verification link for $email: $verify_link");
        
        echo "Registration successful! Check the server logs for your verification link.";
        exit ;
    }
}

require __DIR__ . '/../views/register.view.php';