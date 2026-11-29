<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../validations/user-validation.php';
require_once __DIR__ . '/../../repositories/users-repository.php';
require_once __DIR__ . '/../../validations/post-validation.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/settings/edit-profile.php');
    exit;
}

$user = currentUser();
list($data, $errors) = validateProfileUpdate($_POST, $user['id']);

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: /pages/settings/edit-profile.php');
    exit;
}

$profilePic = null;
if (!empty($_FILES['profile_picture']['name'])) {
    $profilePic = saveUploadedImage($_FILES['profile_picture'], 'profiles', 'profile');
}

updateUserProfile($user['id'], $data['username'], $data['email'], $profilePic);
header('Location: /pages/settings/profile.php');
exit;
