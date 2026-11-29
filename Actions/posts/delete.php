<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../repositories/posts-repository.php';

requireLogin();

$postId = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$post = getPost($postId);

if (!$post || (int) $post['posted_by'] !== (int) $_SESSION['user_id']) {
    header('Location: /pages/admin.php');
    exit;
}

deletePost($postId);
header('Location: /pages/admin.php');
exit;
