<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../validations/user-validation.php';
require_once __DIR__ . '/../../repositories/users-repository.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/settings/change-password.php');
    exit;
}

$user = currentUser();
list($data, $errors) = validatePasswordChange($_POST, $user['password']);

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: /pages/settings/change-password.php');
    exit;
}

updateUserPassword($user['id'], $data['new_password']);
header('Location: /pages/settings/safety.php');
exit;
