<?php

require_once __DIR__ . "/../config/database.php";

$ALLOWED_TYPES = [
    'Streetwear',
    'Ilustrasi',
    '3D',
    'Foto Alam',
    'Anime & Karakter',
    'Karya Kreatif',
    'Seni Digital',
    'Wallpaper',
];

function getPostRequest($request)
{
    $types = $request['types'] ?? [];
    if (!is_array($types)) {
        $types = $types !== '' ? [$types] : [];
    }
    $types = array_values(array_unique(array_filter($types)));

    return [
        "title" => trim($request['title'] ?? ''),
        "description" => trim($request['description'] ?? ''),
        "types" => $types,
    ];
}

function validatePost($request, $requireImage = true)
{
    global $ALLOWED_TYPES;
    $errors = [];
    $data = getPostRequest($request);

    if ($data['title'] === '') {
        $errors['title'] = 'Judul wajib diisi';
    } elseif (strlen($data['title']) > 100) {
        $errors['title'] = 'Judul maksimal 100 karakter';
    }

    $validTypes = array_intersect($data['types'], $ALLOWED_TYPES);
    $data['types'] = array_values($validTypes);
    $data['types_string'] = !empty($data['types']) ? implode(',', $data['types']) : null;

    if ($requireImage) {
        if (empty($_FILES['picture']['name'])) {
            $errors['picture'] = 'Gambar wajib diupload';
        }
    }

    if (!empty($_FILES['picture']['name'])) {
        $file = $_FILES['picture'];
        $allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors['picture'] = 'Gagal upload gambar';
        } elseif (!in_array($file['type'], $allowed)) {
            $errors['picture'] = 'Format gambar harus jpg/png/webp';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $errors['picture'] = 'Ukuran gambar maksimal 5MB';
        }
    }

    return [$data, $errors];
}

function saveUploadedImage($file, $subdir, $prefix = 'img')
{
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
        $ext = 'jpg';
    }

    $filename = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dir = __DIR__ . '/../assets/' . $subdir;
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $target = $dir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return null;
    }

    return '/assets/' . $subdir . '/' . $filename;
}
