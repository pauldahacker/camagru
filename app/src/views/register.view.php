<div class="centered-section">
<?php if ($user): ?>
    <h2>You are already logged in!</h2>
    <p><?php echo "Welcome back, " . htmlspecialchars($user['username']) . "!"; ?></p>
<?php elseif ($mailSent): ?>
    <h2>Registration Successful!</h2>
    <p>Please check your email and click the verification link to activate your account.</p>
<?php elseif ($errors['mail'] ?? false): ?>
    <h2>Registration Failed</h2>
    <p class="regular-error"><?php echo htmlspecialchars($errors['mail']); ?></p>
    <p><a href="/register" class="page-link">Try again</a></p>
<?php else: ?>
    <h2>Register</h2>
    <form action="/register" method="post">
        <span class="register-error"><?php echo htmlspecialchars($errors['email'] ?? ''); ?></span>
        <div class="register-field">
            <label for="mail">Email:</label>
            <input type="email" id="mail" name="mail">
        </div>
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
        
        <button class="page-link slackey-regular" style="margin-top: 1rem;" type="submit">Submit</button>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">

    </form>
    <p>Already have an account? <a href="/login" class="page-link">Login here</a></p>
<?php endif; ?>
</div>
