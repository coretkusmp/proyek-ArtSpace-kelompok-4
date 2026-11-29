<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../repositories/users-repository.php';

requireLogin();

$userId = $_SESSION['user_id'];
deleteUser($userId);

$_SESSION = [];
session_destroy();
header('Location: /index.php');
exit;
