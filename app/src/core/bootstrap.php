<?php

require_once __DIR__ . '/../core/database/Connection.php';
require_once __DIR__ . '/../core/User.php';
require_once __DIR__ . '/../core/Post.php';
require_once __DIR__ . '/../core/Like.php';
require_once __DIR__ . '/../core/Comment.php';
require_once __DIR__ . '/../core/database/UserQueryBuilder.php';
require_once __DIR__ . '/../core/database/PostQueryBuilder.php';
require_once __DIR__ . '/../core/database/LikeQueryBuilder.php';
require_once __DIR__ . '/../core/database/CommentQueryBuilder.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/CSRF.php';

$pdo = Connection::make();
$userQuery = new UserQueryBuilder($pdo);
$postQuery = new PostQueryBuilder($pdo);
$likeQuery = new LikeQueryBuilder($pdo);
$commentQuery = new CommentQueryBuilder($pdo);

CSRF::token();

$userQuery->createUsersTable();
$postQuery->createPostsTable();
$likeQuery->createLikesTable();
$commentQuery->createCommentsTable();

return null;

