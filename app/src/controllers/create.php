<?php

$view = __DIR__ . '/../views/create.view.php';
$title = 'Create Post';
$user = $_SESSION['user'] ?? null;
$errors = [];
$uploadDir = __DIR__ . '/../../public/uploads/';
$pngFsDir = __DIR__ . '/../../public/png/'; // Server filesystem path for overlay PNGs (for server-side compositing)
$pngPublicDir = '/png/'; // Public URL path served by nginx
$pngList = [
    'alien1' => $pngPublicDir . 'alien_1.png',
    'alien2' => $pngPublicDir . 'alien_2.png',
    'alien3' => $pngPublicDir . 'alien_3.png',
    'chamakh' => $pngPublicDir . 'chamakh.png',
    'moustache' => $pngPublicDir . 'moustache.png',
    'orange_hair' => $pngPublicDir . 'orange_hair.png',
];
$imageSize = 600; // 600x600

if (!$user) {
    header('Location: /login');
    exit ;
}

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

/**
 * Resize and crop image to a fixed square size (center-cropped).
 * Uses PHP GD to load, scale, and save.
 */
function resizeAndCropImage($srcPath, $destPath, $size = 600) {
    $info = getimagesize($srcPath);
    if (!$info) {
        return false;
    }
    
    $srcType = $info[2];
    if ($srcType === IMAGETYPE_JPEG) {
        $src = imagecreatefromjpeg($srcPath);
    } elseif ($srcType === IMAGETYPE_PNG) {
        $src = imagecreatefrompng($srcPath);
    } elseif ($srcType === IMAGETYPE_GIF) {
        $src = imagecreatefromgif($srcPath);
    } else {
        return false;
    }
    
    $srcW = imagesx($src);
    $srcH = imagesy($src);
    
    // Calculate center-square crop
    $minDim = min($srcW, $srcH);
    $cropX = (int)(($srcW - $minDim) / 2);
    $cropY = (int)(($srcH - $minDim) / 2);
    
    // Create output canvas and resize
    $out = imagecreatetruecolor($size, $size);
    imagecopyresampled($out, $src, 0, 0, $cropX, $cropY, $size, $size, $minDim, $minDim);
    
    // Save as JPEG and return
    return imagejpeg($out, $destPath, 90);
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

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $tmpPath);

    if (!is_string($mime) || !str_starts_with($mime, 'image/')) {
        die('Only image files are allowed.');
    }

    $info = getimagesize($tmpPath);
    if ($info === false) {
        die('Unsupported image format. Please upload JPG, PNG, or GIF.');
    }

    // Always save as JPEG with fixed 600x600 size
    $fileName = bin2hex(random_bytes(16)) . '.jpg';
    $destination = $uploadDir . $fileName;

    if (!resizeAndCropImage($tmpPath, $destination, $imageSize)) {
        die('Could not process and save image.');
    }

    $query->insertPost($user['id'], '/uploads/' . $fileName);
}

$posts = $query->getPostsByUserId($user['id']);

require_once __DIR__ . '/../views/layout.php';
