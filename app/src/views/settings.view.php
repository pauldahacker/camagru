<div class="centered-section">
    <h2>Settings</h2>
    <?php if ($error): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php else: ?>
        <form action="/settings" method="post">
            <p>Your username:</p>
            <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
            <p>Your email:</p>
            <input type="email" value="<?php echo htmlspecialchars($user['mail']); ?>" disabled>
            <p>To change your password, please use the <a href="/recover" class="btn">Recover Password</a> link.</p>
        </form>
    <?php endif; ?>
</div>
