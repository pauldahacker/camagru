<?php

require_once __DIR__ . '/../core/database/Connection.php';
require_once __DIR__ . '/../core/User.php';
require_once __DIR__ . '/../core/Post.php';
require_once __DIR__ . '/../core/database/QueryBuilder.php';
require_once __DIR__ . '/../core/Router.php';

$query = new QueryBuilder(Connection::make());
$query->createUsersTable();
$query->createPostsTable();

return $query;

