<?php

$view = __DIR__ . '/../views/create.view.php';
$title = 'Create Post';
$user = $_SESSION['user'] ?? null;
$error = null;
$uploadDir = __DIR__ . '/../../public/uploads/';
$pngFsDir = __DIR__ . '/../../public/png/';
$pngPublicDir = '/png/'; // Public URL path served by nginx
$pngList = [
    'Hair' => $pngPublicDir . 'chamakh.png',
    'Orange Hair' => $pngPublicDir . 'orange_hair.png',
    'Moustache' => $pngPublicDir . 'moustache.png',
    'Alien 1' => $pngPublicDir . 'alien_1.png',
    'Alien 2' => $pngPublicDir . 'alien_2.png',
    'Alien 3' => $pngPublicDir . 'alien_3.png',
];
$imageSize = 600; // 600x600

if (!$user) {
    header('Location: /login');
    exit ;
}

/**
 * Resize and crop image to a fixed square size (center-cropped).
 * Uses PHP GD to load, scale, and save.
 */
function resizeAndCropImage($srcPath, $size = 600) {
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
    $minDim = min($srcW, $srcH);
    $cropX = (int)(($srcW - $minDim) / 2);
    $cropY = (int)(($srcH - $minDim) / 2);
    
    // Create output canvas and resize
    $out = imagecreatetruecolor($size, $size);
    imagecopyresampled($out, $src, 0, 0, $cropX, $cropY, $size, $size, $minDim, $minDim);

    return $out;
}

function addOverlayToImage($base, $overlayMeta) {
    // Simple: assume base is 600x600 and overlayMeta.x/y are pixel centers on that canvas
    global $pngList;

    if (empty($overlayMeta['name']) || !isset($pngList[$overlayMeta['name']])) {
        return false;
    }

    $overlayPath = __DIR__ . '/../../public' . $pngList[$overlayMeta['name']];
    if (!is_file($overlayPath)) {
        return false;
    }

    $overlayInfo = getimagesize($overlayPath);
    if ($overlayInfo === false || $overlayInfo[2] !== IMAGETYPE_PNG) {
        return false;
    }

    $overlay = imagecreatefrompng($overlayPath);
    if (!$overlay) {
        return false;
    }

    $scale = 1.0;
    if (isset($overlayMeta['scale']) && is_numeric($overlayMeta['scale'])) {
        $scale = (float) $overlayMeta['scale'];
    }
    if ($scale < 0.1 || $scale > 3) {
        imagedestroy($overlay);
        return false;
    }
    $srcW = imagesx($overlay);
    $srcH = imagesy($overlay);
    $dstW = max(1, min(600, (int) round($srcW * $scale)));
    $dstH = max(1, min(600, (int) round($srcH * $scale)));

    $cx = (isset($overlayMeta['x']) && is_numeric($overlayMeta['x'])) ? (float) $overlayMeta['x'] : 300;
    $cy = (isset($overlayMeta['y']) && is_numeric($overlayMeta['y'])) ? (float) $overlayMeta['y'] : 300;
    $cx = max(0, min(600, $cx));
    $cy = max(0, min(600, $cy));
    $dstX = (int) round($cx - ($dstW / 2));
    $dstY = (int) round($cy - ($dstH / 2));

    imagesavealpha($overlay, true);
    imagealphablending($base, true);
    imagesavealpha($base, true);

    return imagecopyresampled($base, $overlay, $dstX, $dstY, 0, 0, $dstW, $dstH, $srcW, $srcH);
}

function composeImage($srcPath, $overlayMeta, $outputPath) {
    $base = resizeAndCropImage($srcPath);
    if (!$base) {
        return false;
    }
    addOverlayToImage($base, $overlayMeta);
    return imagejpeg($base, $outputPath, 90);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = null;
    if (empty($_FILES['final_image']) || $_FILES['final_image']['error'] !== UPLOAD_ERR_OK) {
        $error = 'No file uploaded. Please choose an image to upload.';
    }
    else {
        $file = $_FILES['final_image'];
        $overlayMetaRaw = $_POST['overlay_meta'] ?? '';
        $overlayMeta = json_decode($overlayMetaRaw, true);

        if (!is_array($overlayMeta) || empty($overlayMeta['name'])) {
            $error = 'No valid overlay selected. Please try again.';
        }
        else {
            $overlayKey = $overlayMeta['name'];
            if (!isset($pngList[$overlayKey])) {
                $error = 'Invalid overlay selected.';
            }
            else {
                $overlayPath = __DIR__ . '/../../public' . $pngList[$overlayKey];

                $tmpPath = $file['tmp_name'];
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $tmpPath);

                if (!is_string($mime) || !str_starts_with($mime, 'image/')) {
                    $error = 'Only image files are allowed. Please upload a valid image.';
                }
                elseif (getimagesize($tmpPath) === false) {
                    $error = 'Unsupported image format. Please upload JPG, PNG, or GIF.';
                }
                else {
                    $fileName = bin2hex(random_bytes(16)) . '.jpg';
                    $destination = $uploadDir . $fileName;
                    $base = resizeAndCropImage($tmpPath);
                    if (!$base) {
                        $error = 'Could not process image. Please try again.';
                    }
                    elseif (!addOverlayToImage($base, $overlayMeta)) {
                        $error = 'Could not apply overlay to image. Please try again.';
                    }
                    elseif (!imagejpeg($base, $destination, 90)) {
                        $error = 'Could not save final image. Please try again.';
                    }
                    else {
                        $query->insertPost($user['id'], '/uploads/' . $fileName);
                    }
                }
            }
        }
    }
}

$posts = $query->getPostsByUserId($user['id']);

require_once __DIR__ . '/../views/layout.php';
