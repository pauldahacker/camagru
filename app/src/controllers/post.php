<?php

$view = __DIR__ . '/../views/post.view.php';
$title = 'Post Details';

$error = '';
$postIdRaw = getStr('id');
$postId = filter_var($postIdRaw, FILTER_VALIDATE_INT);
$action = getStr('action');
$comments = null;

// Email the post's author about a new comment, unless they turned it off
// or are commenting on their own post.
function notifyPostAuthor($userQuery, $post, $commenter, $content) {
    if ((int) $post->userId === (int) $commenter['id']) {
        return;
    }
    $author = $userQuery->getUserById($post->userId);
    if (!$author || !$author->notifyComments) {
        return;
    }
    $link = getenv('BASE_URL') . '/post/' . $post->id;
    $headers = "From: " . getenv('SMTP_FROM') . "\r\n";
    $message = $commenter['username'] . " commented on your picture:\n\n"
        . $content . "\n\nSee it here: " . $link . "\n\n"
        . "You can turn these emails off in your settings.\n";
    mail($author->mail, 'New comment on your Camagru picture', $message, $headers);
}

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
                // Only touch the counter if a row really changed, so a double
                // click can't make the count drift or hit the unique constraint.
                if ($likeQuery->userLiked($postId, $likeUserId)) {
                    if ($likeQuery->removeLike($postId, $likeUserId)) {
                        $postQuery->decrementLikeCount($postId);
                    }
                }
                elseif ($likeQuery->insertLike($postId, $likeUserId)) {
                    $postQuery->incrementLikeCount($postId);
                }
                header('Location: /post/' . $postId);
                exit ;
            }
            elseif ($action === 'delete')
            {
                if ((int) $post->userId !== (int) $user['id']) {
                    http_response_code(403);
                    $error = 'You can only delete your own pictures.';
                }
                elseif ($postQuery->deletePostByOwner($postId, $user['id'])) {
                    // imagePath is always "/uploads/<random>.jpg", written by create.php
                    $file = __DIR__ . '/../../public/uploads/' . basename($post->imagePath);
                    if (is_file($file)) {
                        unlink($file);
                    }
                    header('Location: /create');
                    exit ;
                }
                else {
                    $error = 'Could not delete this picture. Please try again.';
                }
            }
            elseif ($action === 'comment')
            {
                $commentUserId = $user['id'];
                $content = trim(postStr('comment'));
                if ($content === '') {
                    $error = 'Comments cannot be empty';
                }
                elseif (strlen($content) > 1000) {
                    $error = 'Comments cannot exceed 1000 characters';
                }
                else {
                    $commentQuery->insertComment($postId, $commentUserId, $content);
                    notifyPostAuthor($userQuery, $post, $user, $content);
                    header('Location: /post/' . $postId);
                    exit ;
                }
            }
        }
    }
}

require_once __DIR__ . '/../views/layout.php';
