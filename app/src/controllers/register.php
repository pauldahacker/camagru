<?php

require_once __DIR__ . '/../core/validateUser.php';

$user = $_SESSION['user'] ?? null;

if (!$user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['mail'] ?? '';
    $name = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $verification_code = md5(uniqid(rand(), true));
    $errors = validateNewUser($email, $name, $password, $query);
    if (empty($errors)) {
        $query->insert($email, $name, password_hash($password, PASSWORD_DEFAULT), $verification_code);
        $verify_link = "http://localhost:8080/verify?code=$verification_code";
        $headers = "From: " . getenv('SMTP_FROM') . "\r\n";
        $message = "Registration successful! \n\n
        Click the link below to verify your email address:\n\n
        $verify_link\n\n";

        // In case any of our lines are larger than 70 characters, we should use wordwrap()
        $message = wordwrap($message, 70, "\r\n");

        // Send
        mail($email, 'Verify your email', $message, $headers);
        // For development: log the verification link to stderr so you can copy it
        error_log("Verification link for $email: $verify_link");
        
        echo "Registration successful! Check the server logs for your verification link.";
        exit ;
    }
}

require_once __DIR__ . '/../views/register.view.php';
