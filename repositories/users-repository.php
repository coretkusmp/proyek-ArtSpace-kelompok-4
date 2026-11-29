<?php

require_once __DIR__ . "/../config/database.php";

function getUsers()
{
    global $pdo;

    $query = "SELECT * FROM users";
    $stmt = $pdo->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll();
}

function getUser($id)
{
    global $pdo;

    $query = "SELECT * FROM users WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["id" => $id]);

    return $stmt->fetch();
}

function getUserByEmail($email)
{
    global $pdo;

    $query = "SELECT * FROM users WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["email" => $email]);

    return $stmt->fetch();
}

function getUserByUsername($username)
{
    global $pdo;

    $query = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["username" => $username]);

    return $stmt->fetch();
}

function isEmailTaken($email, $excludeId = null)
{
    global $pdo;

    $query = "SELECT COUNT(id) FROM users WHERE email = :email";
    $params = ["email" => $email];
    if ($excludeId) {
        $query .= " AND id != :id";
        $params["id"] = $excludeId;
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    return $stmt->fetchColumn() > 0;
}

function isUsernameTaken($username, $excludeId = null)
{
    global $pdo;

    $query = "SELECT COUNT(id) FROM users WHERE username = :username";
    $params = ["username" => $username];
    if ($excludeId) {
        $query .= " AND id != :id";
        $params["id"] = $excludeId;
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    return $stmt->fetchColumn() > 0;
}

function createUser($username, $email, $password)
{
    global $pdo;

    $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        "username" => $username,
        "email" => $email,
        "password" => $password,
    ]);

    return (int) $pdo->lastInsertId();
}

function updateUserProfile($id, $username, $email, $profilePicture = null)
{
    global $pdo;

    if ($profilePicture !== null) {
        $query = "UPDATE users SET username = :username, email = :email, profile_picture = :profile_picture WHERE id = :id";
        $params = [
            "username" => $username,
            "email" => $email,
            "profile_picture" => $profilePicture,
            "id" => $id,
        ];
    } else {
        $query = "UPDATE users SET username = :username, email = :email WHERE id = :id";
        $params = [
            "username" => $username,
            "email" => $email,
            "id" => $id,
        ];
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
}

function updateUserPassword($id, $password)
{
    global $pdo;

    $query = "UPDATE users SET password = :password WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        "password" => $password,
        "id" => $id,
    ]);
}

function updateUserTheme($id, $theme)
{
    global $pdo;

    $query = "UPDATE users SET theme = :theme WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        "theme" => $theme,
        "id" => $id,
    ]);
}

function updateUserNotifications($id, $enabled, $muted)
{
    global $pdo;

    $query = "UPDATE users SET notifications_enabled = :enabled, notifications_muted = :muted WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        "enabled" => $enabled ? 1 : 0,
        "muted" => $muted ? 1 : 0,
        "id" => $id,
    ]);
}

function deleteUser($id)
{
    global $pdo;

    $query = "DELETE FROM users WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["id" => $id]);
}
