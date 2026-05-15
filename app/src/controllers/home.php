<?php

$view = __DIR__ . '/../views/home.view.php';
$title = 'Home';

// Pass the logged-in user to the home page, if there is one.
$user = $_SESSION['user'] ?? null;

$postsPerPage = 10;
$currentPage = (int) ($_GET['page'] ?? 1);

if ($currentPage < 1) {
	$currentPage = 1;
}

$totalPosts = $query->countPosts();

$totalPages = (int) ceil($totalPosts / $postsPerPage);
if ($totalPages < 1) {
	$totalPages = 1;
}

if ($currentPage > $totalPages) {
	$currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $postsPerPage;
$posts = $query->getPostsPage($postsPerPage, $offset);

require_once __DIR__ . '/../views/layout.php';
