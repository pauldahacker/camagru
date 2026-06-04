<?php

$view = __DIR__ . '/../views/verify.view.php';
$title = 'Verify Email';
$code = $_GET['code'] ?? '';
$error = '';

function verifyUser($userQuery, $code) {
    $error = '';
    $verifiedUser = $userQuery->getUserByVerificationCode($code);
    if (!$verifiedUser) {
        $error = 'The verification code is invalid.';
    }
    elseif ($verifiedUser && $verifiedUser->isVerified) {
        $error = 'Your email is already verified.';
    }
    elseif (!$userQuery->markUserVerifiedByCode($code)) {
        $error = 'Failed to verify email. Please try again.';
    }
    return $error;
}

if ($code) {
    $error = verifyUser($userQuery, $code);
}
else {
    $error = 'No verification code provided.';
}

require_once __DIR__ . '/../views/layout.php';
