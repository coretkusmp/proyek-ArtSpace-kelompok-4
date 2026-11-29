<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../repositories/users-repository.php';

function currentUser()
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return getUser($_SESSION['user_id']);
}

function requireLogin()
{
    if (empty($_SESSION['user_id'])) {
        header('Location: /pages/auth/login.php');
        exit;
    }
}

function isLoggedIn()
{
    return !empty($_SESSION['user_id']);
}

function applyTheme($user = null)
{
    if ($user === null) {
        $user = currentUser();
    }
    if ($user && ($user['theme'] ?? 'light') === 'dark') {
        return 'dark';
    }
    return 'light';
}
