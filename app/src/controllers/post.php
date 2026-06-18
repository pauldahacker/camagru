<?php

$view = __DIR__ . '/../views/post.view.php';
$title = 'Post Details';

$error = '';
$postIdRaw = $_GET['id'] ?? null;
$postId = filter_var($postIdRaw, FILTER_VALIDATE_INT);
$action = $_GET['action'] ?? '';
$comments = null;

if (!$postId) {
    $error = 'A valid post ID is required';
}

else {
    $post = $postQuery->getPostById((int) $postId);
    if (!$post) {
        $error = 'Post not found';
    } else {
        $comments = $commentQuery->getCommentsByPostId($postId);
        foreach ($comments as $comment) {
            $comment->username = $userQuery->getUsernameByUserId($comment->userId);
        }
        $postUsername = $userQuery->getUsernameByUserId($post->userId);
        $postTime = date('F j, Y g:i A', strtotime($post->createdAt));
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            CSRF::validate();
            if (!$user) {
                $error = 'You must be logged in to like or comment on posts!';
            }
            elseif ($action === 'like')
            {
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
            elseif ($action === 'comment')
            {
                $commentUserId = $user['id'];
                $content = trim($_POST['comment'] ?? '');
                if ($content === '') {
                    $error = 'Comments cannot be empty';
                }
                elseif (strlen($content) > 1000) {
                    $error = 'Comments cannot exceed 1000 characters';
                }
                else {
                    $commentQuery->insertComment($postId, $commentUserId, $content);
                    header('Location: /post/' . $postId);
                    exit ;
                }
            }
        }
    }
}

require_once __DIR__ . '/../views/layout.php';
