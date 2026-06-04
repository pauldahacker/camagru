<?php

$view = __DIR__ . '/../views/home.view.php';
$title = 'Home';

$postsPerPage = 10;
$currentPage = (int) ($_GET['page'] ?? 1);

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

require_once __DIR__ . '/../views/layout.php';
