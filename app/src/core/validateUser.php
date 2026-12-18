<?php

// Returns an error message, or null if the password is strong enough.
// Used by registration and password reset so both enforce the same rules.
function validatePassword($password) {
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/';

    if (strlen($password) < 8 || strlen($password) > 255) {
        return 'Password must be 8-255 characters long';
    }
    if (!preg_match($pattern, $password)) {
        return 'Password must contain at least one lowercase letter, one uppercase letter and one digit';
    }
    return null;
}

function validateNewUser($email, $username, $password, $userQuery) {
    $errors = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }
    if (strlen($username) < 3 || strlen($username) > 40) {
        $errors['username'] = 'Username must be 3-40 characters';
    }
    $passwordError = validatePassword($password);
    if ($passwordError) {
        $errors['password'] = $passwordError;
    }
    if ($userQuery->emailExists($email)) {
        $errors['email'] = 'Email already registered';
    }
    if ($userQuery->usernameExists($username)) {
        $errors['username'] = 'Username already taken';
    }
    return $errors;
}
