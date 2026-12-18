<div class="centered-section">
<?php if (empty($error)): ?>
    <h2 class="post-title"><?php echo htmlspecialchars($postUsername); ?>'s Post</h2>
    <div class="post-image-container">
        <img src="<?php echo htmlspecialchars($post->imagePath); ?>" alt="Post">

        <?php if ($user): ?>
        <form class="like-form" method="POST" action="/post/<?php echo htmlspecialchars($postId); ?>/like">
            <button type="submit" class="like-button">
                <img src="/png/heart.png" alt="Like">
                <span class="like-count"><?php echo htmlspecialchars($post->likeCount); ?></span>
            </button>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
        </form>
        <?php else: ?>
        <div class="like-form">
            <span class="like-button" title="Log in to like">
                <img src="/png/heart.png" alt="Likes">
                <span class="like-count"><?php echo htmlspecialchars($post->likeCount); ?></span>
            </span>
        </div>
        <?php endif; ?>
    </div>
    <p class="post-date">Posted on <?php echo htmlspecialchars($postTime); ?></p>
    <?php if ($user && (int) $user['id'] === (int) $post->userId): ?>
        <form class="delete-form" method="POST" action="/post/<?php echo htmlspecialchars($postId); ?>/delete"
              onsubmit="return confirm('Delete this picture? This cannot be undone.');">
            <button type="submit" class="nav-button vast-shadow-regular delete-button">Delete</button>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
        </form>
    <?php endif; ?>
    <div class="comment-area">
        <h3>Comments</h3>
        <?php if ($user): ?>
        <form class="comment-form" method="POST" action="/post/<?php echo htmlspecialchars($postId); ?>/comment">
            <textarea name="comment" id="comment" rows="4" maxlength="1000" placeholder="Leave a comment!" required></textarea>
            <button type="submit" class="comment-button vast-shadow-regular">Post</button>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
        </form>
        <?php else: ?>
        <p><a href="/login" class="page-link">Log in</a> to like and comment.</p>
        <?php endif; ?>
        
        <?php if (empty($comments)): ?>
            <p>No comments yet. Write the first one!</p>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment-box">
                    <p class="vast-shadow-regular"><?= htmlspecialchars($comment->username) ?> on <?= date('F j, Y g:i A', strtotime($comment->createdAt)) ?>:</p>
                    <p><?= htmlspecialchars($comment->content)?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
<?php else: ?>
    <h2>Error</h2>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
</div>
