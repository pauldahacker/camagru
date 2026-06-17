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
    <div class="comment-area">
        <h3>Comments</h3>
        <form class="comment-form" method="POST" action="/post/<?php echo htmlspecialchars($postId); ?>/comment">
            <textarea name="comment" id="comment" rows="4" maxlength="1000" placeholder="Leave a comment!" required></textarea>
            <button type="submit" class="comment-button vast-shadow-regular">Post</button>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
        </form>
        
        <?php if (empty($comments)): ?>
            <p>No comments yet. Write the first one!</p>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment-box">
                    <p class="vast-shadow-regular"><?= htmlspecialchars($userQuery->getUsernameByUserId($comment->userId)) ?> on <?= date('F j, Y g:i A', strtotime($comment->createdAt)) ?>:</p>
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
