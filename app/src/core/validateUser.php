<?php

function validateNewUser($email, $username, $password, $userQuery) {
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
    if ($userQuery->emailExists($email)) {
        $errors['email'] = 'Email already registered';
    }
    if ($userQuery->usernameExists($username)) {
        $errors['username'] = 'Username already taken';
    }
    return $errors;
}
