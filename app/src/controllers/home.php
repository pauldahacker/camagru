<?php

$view = __DIR__ . '/../views/home.view.php';
$title = 'Home';

$postsPerPage = 5;
$currentPage = (int) (getStr('page') ?: 1);

if ($currentPage < 1) {
	$currentPage = 1;
}

$totalPosts = $postQuery->countPosts();

$totalPages = (int) ceil($totalPosts / $postsPerPage);
if ($totalPages < 1) {
	$totalPages = 1;
}

if ($currentPage > $totalPages) {
	$currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $postsPerPage;
$posts = $postQuery->getPostsPage($postsPerPage, $offset);

foreach ($posts as $post) {
	$post->username = $userQuery->getUsernameByUserId($post->userId);
}

require_once __DIR__ . '/../views/layout.php';
