<?php

$view = __DIR__ . '/../views/recover.view.php';
$title = 'Recover Password';
$errors = [];
$mailSent = false;
$code = $_GET['code'] ?? '';
$passwordReset = false;

if ($user && !$user['is_verified']) {
    $errors['invalid_user'] = 'You must be a verified user to access this page.';
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['code'])) {
        $codePost = $_POST['code'];
        $newPassword = $_POST['password'] ?? '';
        if (strlen($newPassword) < 8 || strlen($newPassword) > 255) {
            $errors['password'] = 'Password must be 8-255 characters long';
        } else {
            $verifiedUser = $query->getUserByVerificationCode($codePost);
            if (!$verifiedUser) {
                $errors['invalid_code'] = 'The verification code is invalid or has already been used.';
            } else {
                if (!$query->updatePasswordByEmail($verifiedUser->mail, password_hash($newPassword, PASSWORD_DEFAULT))) {
                    $errors['password_update'] = 'Failed to reset password. Please try again.';
                } else {
                    $query->updateVerificationCodeByEmail($verifiedUser->mail, null);
                    $passwordReset = true;
                }
            }
        }
    }
    else {
        $verificationCode = bin2hex(random_bytes(16));
        $email = $_POST['mail'] ?? '';
        if ($query->updateVerificationCodeByEmail($email, $verificationCode)) {
            $verifyLink = getenv('BASE_URL') . "/recover?code=$verificationCode";
            $headers = "From: " . getenv('SMTP_FROM') . "\r\n";
            $message = "Click this link to reset your password:\n\n$verifyLink\n\n";
            $message = wordwrap($message, 70, "\r\n");

            // Send
            if (mail($email, 'Reset Your Camagru Password', $message, $headers)) {
                $mailSent = true;
                // Do NOT persist the hashed password here; user will set it when they follow the link
            } else {
                $errors['email'] = "Failed to send verification email. Please try again.";
            }
        }
        else {
            $errors['email'] = "Email address not found. Please check and try again.";
        }
    }
}

require_once __DIR__ . '/../views/layout.php';
