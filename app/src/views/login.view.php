<div class="centered-section">
<?php if ($user): ?>
    <h2>You are already logged in!</h2>
    <p><?php echo "Welcome back, " . htmlspecialchars($user['username']) . "!"; ?></p>
<?php else: ?>
    <h2>Log in with your credentials</h2>
    <?php if (!empty($_GET['mail_sent'])): ?>
        <p>A verification email has been sent to your new address. Please check your inbox to verify your email and then log in again.</p>
    <?php endif; ?>
    <form action="/login" method="post">
        <span class="register-error"><?php echo htmlspecialchars($errors['username'] ?? ''); ?></span>
        <div class="register-field">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username">
        </div>
        <span class="register-error"><?php echo htmlspecialchars($errors['password'] ?? ''); ?></span>
        <div class="register-field">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
        </div>
        <button class="page-link slackey-regular" style="margin-top: 1rem;" type="submit">Login</button>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
    </form>
    <a href="/recover" class="page-link slackey-regular" style="margin-top: 1rem;" type="button">Forgot Password</a>
    <p>Don't have an account? <a href="/register" class="page-link">Register here</a></p>
<?php endif; ?>
</div>
