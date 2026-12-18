<?php

$view = __DIR__ . '/../views/settings.view.php';
$title = 'Settings';

require_once __DIR__ . '/../core/validateUser.php';

$errors = [];

if (!$user) {
    $errors['not_logged_in'] = 'You must be logged in to access this page.';
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'notifications') {
    CSRF::validate();
    $userQuery->updateNotifyCommentsById($user['id'], isset($_POST['notify_comments']));
    header('Location: /settings?saved=1');
    exit ;
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::validate();
    $newUsername = trim(postStr('username'));
    $newEmail = trim(postStr('mail'));
    $userId = $user['id'];
    $updated = false;
    if (($newUsername === '' || $newUsername === $user['username']) && ($newEmail === '' || $newEmail === $user['mail'])) {
        $errors['no_changes'] = 'Please enter a new username or email to update your profile.';
    }
    else {
        if ($newUsername !== '' && $newUsername !== $user['username']) {
            if (strlen($newUsername) < 3 || strlen($newUsername) > 40) {
                $errors['username'] = 'Username must be 3-40 characters';
            } elseif ($userQuery->usernameExists($newUsername)) {
                $errors['username'] = 'Username already taken';
            }
        }

        if ($newEmail !== '' && $newEmail !== $user['mail']) {
            if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                $errors['mail'] = 'Invalid email format';
            } elseif ($userQuery->emailExists($newEmail)) {
                $errors['mail'] = 'Email already registered';
            }
        }
    }
    if (!isset($errors['username']) && !isset($errors['no_changes']) && $newUsername !== '' && $newUsername !== $user['username']) {
        $updated = $userQuery->updateUsernameById($userId, $newUsername);
        $freshUser = $userQuery->getUserById($userId);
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
    if (!isset($errors['mail']) && !isset($errors['no_changes']) && $newEmail !== '' && $newEmail !== $user['mail']) {
        $verificationCode = bin2hex(random_bytes(16));
        $verifyLink = getenv('BASE_URL') . "/verify?code=$verificationCode";
        $headers = "From: " . getenv('SMTP_FROM') . "\r\n";
        $message = "Click this link to verify your new email:\n\n$verifyLink\n\n";
        $message = wordwrap($message, 120, "\r\n");

        if (mail($newEmail, 'Verify Your New Email', $message, $headers)) {
            $mailSent = true;
            $userQuery->updateVerificationCodeById($userId, $verificationCode);
            $userQuery->markUserUnverifiedById($userId);
            $updated = $userQuery->updateEmailById($userId, $newEmail) || $updated;
            session_destroy();
            header('Location: /login?mail_sent=1');
            exit ;
        } else {
            $errors['mail'] = "Failed to send verification email. Please try again.";
        }
    }
}

$notifyComments = true;
if ($user) {
    $freshUser = $userQuery->getUserById($user['id']);
    $notifyComments = $freshUser ? (bool) $freshUser->notifyComments : true;
}

require_once __DIR__ . '/../views/layout.php';
