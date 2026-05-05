<?php

$code = $_GET['code'] ?? '';

if (empty($code)) {
    echo "<h1>Invalid verification link.</h1><p><a href='/'>Home</a></p>";
    exit;
}

$user = $query->getUserByVerificationCode($code);
if (!$user) {
    echo "<h1>Invalid or expired verification code.</h1><p><a href='/'>Home</a></p>";
    exit;
}

$ok = $query->markUserVerifiedByCode($code);
if ($ok) {
    echo "<h1>Account verified!</h1><p>Your account is now active. <a href='/login'>Log in</a></p>";
} else {
    echo "<h1>Verification failed.</h1><p><a href='/'>Home</a></p>";
}

exit;
