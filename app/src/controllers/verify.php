<?php

$view = __DIR__ . '/../views/verify.view.php';
$title = 'Verify Account';
$code = $_GET['code'] ?? '';
$user = $_SESSION['user'] ?? null;
$error = '';

function verifyUser($query, $code) {
    $error = '';
    $verifiedUser = $query->getUserByVerificationCode($code);
    if (!$verifiedUser) {
        $error = 'invalid_code';
    }
    elseif ($verifiedUser && $verifiedUser->isVerified) {
        $error = 'already_verified';
    }
    elseif (!$query->markUserVerifiedByCode($code)) {
        $error = 'verification_failed';
    }
    return $error;
}

if ($code) {
    $error = verifyUser($query, $code);
}
else {
    $error = 'no_code';
}

require_once __DIR__ . '/../views/layout.php';
