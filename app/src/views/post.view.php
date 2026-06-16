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
    
    <form class="comment-form" method="POST" action="/post/<?php echo htmlspecialchars($postId); ?>/comment">
        <p>Leave a Comment!</p>
        <?php if (empty($comments)): ?>
            <p>No comments yet. Be the first!</p>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <p class="vast-shadow-regular"><?= htmlspecialchars($userQuery->getUsernameByUserId($comment->userId)) ?> on <?= date('F j, Y g:i A', strtotime($comment->createdAt)) ?>:</p>
                <p><?= htmlspecialchars($comment->content)?></p>
            <?php endforeach; ?>
        <?php endif; ?>
        <input name="comment" id="comment">
        <button type="submit" class="comment-button">Post</button>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
    </form>
<?php else: ?>
    <h2>Error</h2>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
</div>
