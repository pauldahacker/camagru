<?php

function validateNewUser($email, $username, $password, $userQuery) {
    $errors = [];
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }
    if (strlen($username) < 3 || strlen($username) > 40) {
        $errors['username'] = 'Username must be 3-40 characters';
    }
    if ($password && (strlen($password) < 8 || strlen($password) > 255)) {
        $errors['password'] = 'Password must be 8-255 characters long';
    }
    elseif (!preg_match($pattern, $password)) {
        $errors['password'] = 'Password must contain at least one uppercase and one digit';
    }
    if ($userQuery->emailExists($email)) {
        $errors['email'] = 'Email already registered';
    }
    if ($userQuery->usernameExists($username)) {
        $errors['username'] = 'Username already taken';
    }
    return $errors;
}
