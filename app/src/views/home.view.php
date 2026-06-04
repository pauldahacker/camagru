<div class="home-container">
<?php if ($user): ?>
    <h2 class="welcome-message"><?php echo "Welcome to Camagru, " . htmlspecialchars($user['username']) . "!"; ?></h2>
<?php else: ?>
    <h2 class="welcome-message">Welcome to Camagru!</h2>
<?php endif; ?>

<div class="posts-container">
    <?php if (empty($posts)): ?>
        <p>No posts yet. Be the first to create one!</p>
    <?php else: ?>
        <div class="posts-grid">
            <?php foreach ($posts as $post): ?>
                <a href="/post?id=<?= htmlspecialchars($post->id) ?>" class="post">
                    <img src="<?php echo htmlspecialchars($post->imagePath); ?>" alt="Post">
                    <p>Posted by <?= htmlspecialchars($userQuery->getUsernameByUserId($post->userId)) ?> on <?= date('F j, Y g:i A', strtotime($post->createdAt)) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($totalPages) && $totalPages > 1): ?>
    <nav class="pagination" aria-label="Posts pagination">
        <?php if ($currentPage > 1): ?>
            <a class="page-link vast-shadow-regular" href="/?page=<?= $currentPage - 1 ?>">Previous</a>
        <?php endif; ?>

        <?php for ($page = 1; $page <= $totalPages; $page++): ?>
            <?php if ($page === $currentPage): ?>
                <span class="page-link current vast-shadow-regular" aria-current="page" aria-label="Current page, page <?= $page ?>"><?= $page ?></span>
            <?php else: ?>
                <a class="page-link vast-shadow-regular" href="/?page=<?= $page ?>" aria-label="Go to page <?= $page ?>"><?= $page ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a class="page-link vast-shadow-regular" href="/?page=<?= $currentPage + 1 ?>">Next</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
</div>
