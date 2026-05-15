<?php

$view = __DIR__ . '/../views/create.view.php';
$title = 'Create Post';
$user = $_SESSION['user'] ?? null;
$errors = [];
$posts = [];
$uploadDir = __DIR__ . '/../../public/uploads/';

if (!$user) {
    header('Location: /login');
    exit ;
}

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['image'])) {
        $file = $_FILES['image'];
    } elseif (isset($_FILES['webcam_image'])) {
        $file = $_FILES['webcam_image'];
    } else {
        die('No valid file uploaded.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        die('Upload failed.');
    }

    $tmpPath = $file['tmp_name'];

    $info = getimagesize($tmpPath);
    if ($info === false) {
        die('Only image files are allowed.');
    }

    $extension = match ($info[2]) {
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_GIF => 'gif',
        default => null,
    };

    if ($extension === null) {
        die('Unsupported image type.');
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
    $destination = $uploadDir . $fileName;

    if (!move_uploaded_file($tmpPath, $destination)) {
        die('Could not save uploaded file.');
    }

    $query->insertPost($user['id'], '/uploads/' . $fileName);
}

require_once __DIR__ . '/../views/layout.php';
