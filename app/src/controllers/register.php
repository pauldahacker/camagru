<?php

require_once __DIR__ . '/../core/validateUser.php';

$view = __DIR__ . '/../views/register.view.php';
$title = 'Register';
$user = $_SESSION['user'] ?? null;
$errors = [];
$mailSent = false;

if (!$user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['mail'] ?? '';
    $name = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $verificationCode = bin2hex(random_bytes(16));
    $errors = validateNewUser($email, $name, $password, $query);
    if (empty($errors)) {
        $verifyLink = getenv('BASE_URL') . "/verify?code=$verificationCode";
        $headers = "From: " . getenv('SMTP_FROM') . "\r\n";
        $message = "Click this link to verify your account:\n\n$verifyLink\n\n";
        $message = wordwrap($message, 70, "\r\n");

        // Send
        if (mail($email, 'Verify Your Camagru Account', $message, $headers)) {
            $mailSent = true;
            $query->insertUser($email, $name, password_hash($password, PASSWORD_DEFAULT), $verificationCode);
        } else {
            $errors["mail"] = "Failed to send verification email. Please try again.";
        }
    }
}

require_once __DIR__ . '/../views/layout.php';
