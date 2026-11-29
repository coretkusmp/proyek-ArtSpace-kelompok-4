<?php

require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../repositories/users-repository.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/settings/notifications.php');
    exit;
}

$enabled = isset($_POST['notifications_enabled']);
$muted = isset($_POST['notifications_muted']);
updateUserNotifications($_SESSION['user_id'], $enabled, $muted);
header('Location: /pages/settings/notifications.php');
exit;
