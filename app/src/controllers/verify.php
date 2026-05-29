<?php

$view = __DIR__ . '/../views/verify.view.php';
$title = 'Verify Account';
$code = $_GET['code'] ?? '';
$error = '';

function verifyUser($query, $code) {
    $error = '';
    $verifiedUser = $query->getUserByVerificationCode($code);
    if (!$verifiedUser) {
        $error = 'The verification code is invalid.';
    }
    elseif ($verifiedUser && $verifiedUser->isVerified) {
        $error = 'Your account is already verified.';
    }
    elseif (!$query->markUserVerifiedByCode($code)) {
        $error = 'Failed to verify account. Please try again.';
    }
    return $error;
}

if ($code) {
    $error = verifyUser($query, $code);
}
else {
    $error = 'No verification code provided.';
}

require_once __DIR__ . '/../views/layout.php';
