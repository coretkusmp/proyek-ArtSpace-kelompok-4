<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../repositories/users-repository.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/settings/theme.php');
    exit;
}

$theme = isset($_POST['dark_theme']) ? 'dark' : 'light';
updateUserTheme($_SESSION['user_id'], $theme);
header('Location: /pages/settings/theme.php');
exit;
