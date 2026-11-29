<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../validations/user-validation.php';
require_once __DIR__ . '/../../repositories/users-repository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/auth/login.php');
    exit;
}

list($data, $errors) = validateLogin($_POST);

if (empty($errors)) {
    $user = getUserByEmail($data['email']);
    if (!$user || $user['password'] !== $data['password']) {
        $errors['email'] = 'Email atau password salah';
    }
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['email' => $data['email']];
    header('Location: /pages/auth/login.php');
    exit;
}

$_SESSION['user_id'] = $user['id'];
header('Location: /pages/home.php');
exit;
