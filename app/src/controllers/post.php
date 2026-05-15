<?php

$view = __DIR__ . '/../views/post.view.php';
$title = 'Post Details';

$error = '';
$postId = $_GET['id'] ?? null;
if (!$postId) {
    $error = 'Post ID is required';
}

if (empty($error)) {
    $post = $query->getPostById($postId);
    if (!$post) {
        $error = 'Post not found';
    }
    $postUsername = $query->getUsernameByUserId($post->userId);
}

require_once __DIR__ . '/../views/layout.php';
