<div class="centered-section">
<?php if (empty($error)): ?>
    <h2 class="post-title"><?php echo htmlspecialchars($postUsername); ?>'s Post</h2>
    <div class="post-image-container">
        <img src="<?php echo htmlspecialchars($post->imagePath); ?>" alt="Post">
    </div>
    <p class="post-date">Posted on <?php echo date('F j, Y g:i A', strtotime($post->createdAt)); ?></p>
<?php else: ?>
    <h2>Error</h2>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
</div>
