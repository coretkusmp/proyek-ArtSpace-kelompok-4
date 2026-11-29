<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../validations/post-validation.php';
require_once __DIR__ . '/../../repositories/posts-repository.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/admin.php');
    exit;
}

$postId = (int) ($_POST['id'] ?? 0);
$post = getPost($postId);

if (!$post || (int) $post['posted_by'] !== (int) $_SESSION['user_id']) {
    header('Location: /pages/admin.php');
    exit;
}

list($data, $errors) = validatePost($_POST, false);

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'title' => $data['title'],
        'description' => $data['description'],
        'types' => $data['types'],
    ];
    header('Location: /pages/edit.php?id=' . $postId);
    exit;
}

$picturePath = null;
if (!empty($_FILES['picture']['name'])) {
    $picturePath = saveUploadedImage($_FILES['picture'], 'posts', 'post');
    if (!$picturePath) {
        $_SESSION['errors'] = ['picture' => 'Gagal menyimpan gambar'];
        header('Location: /pages/edit.php?id=' . $postId);
        exit;
    }
}

updatePost($postId, $data['title'], $data['description'], $data['types_string'], $picturePath);
header('Location: /pages/admin.php');
exit;
