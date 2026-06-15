<div class="centered-section">
<?php if (empty($error)): ?>
    <h2 class="post-title"><?php echo htmlspecialchars($postUsername); ?>'s Post</h2>
    <div class="post-image-container">
        <img src="<?php echo htmlspecialchars($post->imagePath); ?>" alt="Post">

        <form class="like-form" method="POST" action="/post/<?php echo htmlspecialchars($postId); ?>/like">
            <button type="submit" class="like-button">
                <img src="/png/heart.png" alt="Like">
                <span class="like-count"><?php echo htmlspecialchars($post->likeCount); ?></span>
            </button>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
        </form>
    </div>
    <p class="post-date">Posted on <?php echo htmlspecialchars($postTime); ?></p>
<?php else: ?>
    <h2>Error</h2>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
</div>
