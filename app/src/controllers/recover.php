<?php

$view = __DIR__ . '/../views/recover.view.php';
$title = 'Recover Password';
$errors = [];
$mailSent = false;
$code = $_GET['code'] ?? ($_POST['code'] ?? '');
$passwordReset = false;

if ($user && !$user['is_verified']) {
    $errors['invalid_user'] = 'You must be a verified user to access this page.';
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::validate();
    if (!empty($_POST['code'])) {
        $codePost = $_POST['code'];
        $newPassword = $_POST['password'] ?? '';
        if (strlen($newPassword) < 8 || strlen($newPassword) > 255) {
            $errors['password'] = 'Password must be 8-255 characters long';
        } else {
            $verifiedUser = $userQuery->getUserByVerificationCode($codePost);
            if (!$verifiedUser) {
                $errors['invalid_code'] = 'The verification code is invalid or has already been used.';
            } else {
                if (!$userQuery->updatePasswordById($verifiedUser->id, password_hash($newPassword, PASSWORD_DEFAULT))) {
                    $errors['password_update'] = 'Failed to reset password. Please try again.';
                } else {
                    $userQuery->updateVerificationCodeById($verifiedUser->id, null);
                    $passwordReset = true;
                }
            }
        }
    }
    else {
        $verificationCode = bin2hex(random_bytes(16));
        $email = $user['mail'] ?? ($_POST['mail'] ?? '');
        if ($userQuery->updateVerificationCodeByEmail($email, $verificationCode)) {
            $verifyLink = getenv('BASE_URL') . "/recover?code=$verificationCode";
            $headers = "From: " . getenv('SMTP_FROM') . "\r\n";
            $message = "Click this link to reset your password:\n\n$verifyLink\n\n";
            $message = wordwrap($message, 120, "\r\n");

            // Send
            if (mail($email, 'Reset Your Camagru Password', $message, $headers)) {
                $mailSent = true;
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
