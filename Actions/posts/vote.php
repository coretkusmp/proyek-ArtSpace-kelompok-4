<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../repositories/posts-repository.php';

requireLogin();

$postId = (int) ($_POST['post_id'] ?? $_GET['post_id'] ?? 0);
$vote = (int) ($_POST['vote'] ?? $_GET['vote'] ?? 0);

if (!in_array($vote, [1, -1], true) || !$postId) {
    header('Location: /pages/posts/show.php?id=' . $postId);
    exit;
}

$post = getPost($postId);
if (!$post) {
    header('Location: /pages/home.php');
    exit;
}

setVote($_SESSION['user_id'], $postId, $vote);
header('Location: /pages/posts/show.php?id=' . $postId);
exit;
