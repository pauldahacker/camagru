<?php

$view = __DIR__ . '/../views/login.view.php';
$title = 'Login';


function validateLogin($user, $password) {
    $errors = [];
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/';

    if (strlen($password) < 8 || strlen($password) > 255) {
        $errors['password'] = 'Password must be 8-255 characters long';
    }
    elseif (!preg_match($pattern, $password)) {
        $errors['password'] = 'Password must contain at least one uppercase and one digit';
    }
    elseif (!password_verify($password, $user->password)) {
        $errors['password'] = 'Incorrect password';
    }
    if (!$user->isVerified) {
        $errors['username'] = 'Please verify your email before logging in';
    }
    return $errors;
}

if (!$user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::validate();
    $name = postStr('username');
    $password = postStr('password');
    $validUser = $userQuery->getUserByUsername($name);
    if (!$validUser) {
        $errors['username'] = 'Username not found';
    } else {
        $errors = validateLogin($validUser, $password);
    }
    
    if (empty($errors)) {
        session_regenerate_id(true); // new session id on login (prevents session fixation)
        $_SESSION['user'] = [
            'id' => $validUser->id,
            'username' => $validUser->username,
            'mail' => $validUser->mail,
            'is_verified' => $validUser->isVerified,
        ];
        header('Location: /');
        exit ;
    }
}

require_once __DIR__ . '/../views/layout.php';
