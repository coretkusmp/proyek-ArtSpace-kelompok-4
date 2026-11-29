<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../validations/post-validation.php';
require_once __DIR__ . '/../../repositories/posts-repository.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/create.php');
    exit;
}

list($data, $errors) = validatePost($_POST, true);

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'title' => $data['title'],
        'description' => $data['description'],
        'types' => $data['types'],
    ];
    header('Location: /pages/create.php');
    exit;
}

$picturePath = saveUploadedImage($_FILES['picture'], 'posts', 'post');
if (!$picturePath) {
    $_SESSION['errors'] = ['picture' => 'Gagal menyimpan gambar'];
    $_SESSION['old'] = [
        'title' => $data['title'],
        'description' => $data['description'],
        'types' => $data['types'],
    ];
    header('Location: /pages/create.php');
    exit;
}

createPost(
    $data['title'],
    $data['description'],
    $picturePath,
    $data['types_string'],
    $_SESSION['user_id']
);

header('Location: /pages/home.php');
exit;
