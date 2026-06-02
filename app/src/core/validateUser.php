<?php

function validateNewUser($email, $username, $password, $query) {
    $errors = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }
    if (strlen($username) < 3 || strlen($username) > 40) {
        $errors['username'] = 'Username must be 3-40 characters';
    }
    if ($password && (strlen($password) < 8 || strlen($password) > 255)) {
        $errors['password'] = 'Password must be 8-255 characters long';
    }
    if ($query->emailExists($email)) {
        $errors['email'] = 'Email already registered';
    }
    if ($query->usernameExists($username)) {
        $errors['username'] = 'Username already taken';
    }
    return $errors;
}

function validateLogin($user, $password) {
    $errors = [];

    if (strlen($password) < 8 || strlen($password) > 255) {
        $errors['password'] = 'Password must be 8-255 characters long';
    }
    if (!password_verify($password, $user->password)) {
        $errors['password'] = 'Incorrect password';
    }
    if (!$user->isVerified) {
        $errors['username'] = 'Please verify your email before logging in';
    }
    return $errors;
}
