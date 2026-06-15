<?php

$view = __DIR__ . '/../views/post.view.php';
$title = 'Post Details';

$error = '';
$postIdRaw = $_GET['id'] ?? null;
$postId = filter_var($postIdRaw, FILTER_VALIDATE_INT);
$action = $_GET['action'] ?? '';

if (!$postId) {
    $error = 'A valid post ID is required';
}

else {
    $post = $postQuery->getPostById((int) $postId);
    if (!$post) {
        $error = 'Post not found';
    } else {
        $postUsername = $userQuery->getUsernameByUserId($post->userId);
        $postTime = date('F j, Y g:i A', strtotime($post->createdAt));
        if ($action === 'like' && $_SERVER['REQUEST_METHOD'] == 'POST') {
            CSRF::validate();
            if (!$user) {
                $error = 'You must be logged in to like posts!';
            } else {
                $likeUserId = $user['id'];
                if ($likeQuery->userLiked($postId, $likeUserId)) {
                    $likeQuery->removeLike($postId, $likeUserId);
                    $postQuery->decrementLikeCount($postId);
                }
                else {
                    $likeQuery->insertLike($postId, $likeUserId);
                    $postQuery->incrementLikeCount($postId);
                }
                header('Location: /post/' . $postId);
                exit ;
            }
        }
    }
}

require_once __DIR__ . '/../views/layout.php';
