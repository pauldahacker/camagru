<?php

function validateNewUser($email, $username, $password, $query) {
    $errors = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }
    if (strlen($username) < 3 || strlen($username) > 20) {
        $errors['username'] = 'Username must be 3-20 characters';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters';
    }
    if ($query->emailExists($email)) {
        $errors['email'] = 'Email already registered';
    }
    if ($query->usernameExists($username)) {
        $errors['username'] = 'Username already taken';
    }
    return $errors;
}

function validateLogin($username, $password, $query) {
    $errors = [];

    if (strlen($username) < 3 || strlen($username) > 20) {
        $errors['username'] = 'Username must be 3-20 characters';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters';
    }
    if (!$query->usernameExists($username)) {
        $errors['username'] = 'Username not found';
    }
    else {
        $user = $query->getUserByUsername($username);
        if (!password_verify($password, $user->password)) {
            $errors['password'] = 'Incorrect password';
        }
        if (!$user->is_verified) {
            $errors['username'] = 'Please verify your email before logging in';
        }
    }
    return $errors;
}

function validateEmail($username, $code, $query) {
    $errors = [];
    $user = $query->getUserByUsername($username);
    if (!$user) {
        $errors['username'] = 'Username not found';
    }
    else if ($user->verification_code !== $code) {
        $errors['code'] = 'Invalid verification code';
    }
    return $errors;
}