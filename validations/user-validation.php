<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/users-repository.php";

function getUserRequest($request)
{
    return [
        "username" => trim($request['username'] ?? ''),
        "email" => trim($request['email'] ?? ''),
        "password" => $request['password'] ?? '',
    ];
}

function validateSignup($request)
{
    $errors = [];
    $data = getUserRequest($request);

    if ($data['username'] === '') {
        $errors['username'] = 'Username wajib diisi';
    } elseif (strlen($data['username']) > 30) {
        $errors['username'] = 'Username maksimal 30 karakter';
    } elseif (isUsernameTaken($data['username'])) {
        $errors['username'] = 'Username sudah digunakan';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Email wajib diisi';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid';
    } elseif (isEmailTaken($data['email'])) {
        $errors['email'] = 'Email sudah digunakan';
    }

    if ($data['password'] === '') {
        $errors['password'] = 'Password wajib diisi';
    } elseif (strlen($data['password']) < 4) {
        $errors['password'] = 'Password minimal 4 karakter';
    }

    return [$data, $errors];
}

function validateLogin($request)
{
    $errors = [];
    $email = trim($request['email'] ?? '');
    $password = $request['password'] ?? '';

    if ($email === '') {
        $errors['email'] = 'Email wajib diisi';
    }
    if ($password === '') {
        $errors['password'] = 'Password wajib diisi';
    }

    return [['email' => $email, 'password' => $password], $errors];
}

function validateProfileUpdate($request, $userId)
{
    $errors = [];
    $username = trim($request['username'] ?? '');
    $email = trim($request['email'] ?? '');

    if ($username === '') {
        $errors['username'] = 'Username wajib diisi';
    } elseif (strlen($username) > 30) {
        $errors['username'] = 'Username maksimal 30 karakter';
    } elseif (isUsernameTaken($username, $userId)) {
        $errors['username'] = 'Username sudah digunakan';
    }

    if ($email === '') {
        $errors['email'] = 'Email wajib diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid';
    } elseif (isEmailTaken($email, $userId)) {
        $errors['email'] = 'Email sudah digunakan';
    }

    return [['username' => $username, 'email' => $email], $errors];
}

function validatePasswordChange($request, $currentPassword)
{
    $errors = [];
    $old = $request['old_password'] ?? '';
    $new = $request['new_password'] ?? '';
    $confirm = $request['confirm_password'] ?? '';

    if ($old === '') {
        $errors['old_password'] = 'Password lama wajib diisi';
    } elseif ($old !== $currentPassword) {
        $errors['old_password'] = 'Password lama salah';
    }

    if ($new === '') {
        $errors['new_password'] = 'Password baru wajib diisi';
    } elseif (strlen($new) < 4) {
        $errors['new_password'] = 'Password baru minimal 4 karakter';
    }

    if ($confirm !== $new) {
        $errors['confirm_password'] = 'Konfirmasi password tidak cocok';
    }

    return [['new_password' => $new], $errors];
}
