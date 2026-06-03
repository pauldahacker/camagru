<?php

$view = __DIR__ . '/../views/settings.view.php';
$title = 'Settings';

require_once __DIR__ . '/../core/validateUser.php';

$errors = [];

if (!$user) {
    $errors['not_logged_in'] = 'You must be logged in to access this page.';
}

// Handle profile updates
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUsername = trim($_POST['username'] ?? '');
    $newEmail = trim($_POST['mail'] ?? '');
    $userId = $user['id'];
    $updated = false;
    $errors = validateNewUser($newEmail, $newUsername, null, $query);
    if ($newUsername === '' && $newEmail === '') {
        $errors['no_changes'] = 'Please enter a new username or email to update your profile.';
    }
    if (!isset($errors['username']) && !isset($errors['no_changes'])) {
        $updated = $query->updateUsernameById($userId, $newUsername);
        $freshUser = $query->getUserById($userId);
        if ($freshUser) {
            $_SESSION['user'] = [
                'id' => $freshUser->id,
                'username' => $freshUser->username,
                'mail' => $freshUser->mail,
                'is_verified' => $freshUser->isVerified,
            ];
            $user = $_SESSION['user'];
        }
    }
    if (!isset($errors['email']) && !isset($errors['no_changes'])) {
        $verificationCode = bin2hex(random_bytes(16));
        $verifyLink = getenv('BASE_URL') . "/verify?code=$verificationCode";
        $headers = "From: " . getenv('SMTP_FROM') . "\r\n";
        $message = "Click this link to verify your new email:\n\n$verifyLink\n\n";
        $message = wordwrap($message, 100, "\r\n");

        if (mail($newEmail, 'Verify Your New Email', $message, $headers)) {
            $mailSent = true;
            $query->updateVerificationCodeById($userId, $verificationCode);
            $query->markUserUnverifiedById($userId);
            $updated = $query->updateEmailById($userId, $newEmail) || $updated;
            session_destroy();
            header('Location: /login');
            exit ;
        } else {
            $errors['email'] = "Failed to send verification email. Please try again.";
        }
    }
}

require_once __DIR__ . '/../views/layout.php';
