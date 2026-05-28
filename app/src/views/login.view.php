<div class="centered-section">
<?php if ($user): ?>
    <h2>You are already logged in!</h2>
    <p><?php echo "Welcome back, " . htmlspecialchars($user['username']) . "!"; ?></p>
    <p><a href="/">Go to home</a></p>
<?php else: ?>
    <h2>Log in with your credentials</h2>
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
        <a href="/forgot-password" class="page-link slackey-regular" style="margin-top: 1rem; margin-right: 1rem;" type="button">Forgot Password</a>
        <button class="page-link slackey-regular" style="margin-top: 1rem;" type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="/register" class="page-link">Register here</a></p>
<?php endif; ?>
</div>
