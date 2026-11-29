<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../validations/user-validation.php';
require_once __DIR__ . '/../../repositories/users-repository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/auth/signup.php');
    exit;
}

list($data, $errors) = validateSignup($_POST);

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'username' => $data['username'],
        'email' => $data['email'],
    ];
    header('Location: /pages/auth/signup.php');
    exit;
}

$userId = createUser($data['username'], $data['email'], $data['password']);
$_SESSION['user_id'] = $userId;
header('Location: /pages/home.php');
exit;
