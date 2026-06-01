<div class="centered-section">
    <h2>Recover Password</h2>
    <?php if ($errors['invalid_user'] ?? false): ?>
        <p><?php echo htmlspecialchars($errors['invalid_user']); ?></p>
    <?php elseif ($errors['invalid_code'] ?? false): ?>
        <p><?php echo htmlspecialchars($errors['invalid_code']); ?></p>
    <?php elseif ($errors['password_update'] ?? false): ?>
        <p><?php echo htmlspecialchars($errors['password_update']); ?></p>
    <?php elseif ($mailSent): ?>
        <p>A password reset link has been sent to your email. Please check your inbox.</p>
    <?php elseif ($passwordReset): ?>
        <p>Your password has been reset! You can now log in with your new password.</p>
    <?php else: ?>
        <?php if (!empty($code)): ?>
            <form action="/recover" method="post">
                <input type="hidden" name="code" value="<?= htmlspecialchars($code) ?>">
                <span class="register-error"><?php echo htmlspecialchars($errors['password'] ?? ''); ?></span>
                <div class="register-field">
                    <label for="password">New Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button class="page-link slackey-regular" style="margin-top: 1rem;" type="submit">Reset Password</button>
            </form>
        <?php else: ?>
            <form action="/recover" method="post">
                <span class="register-error"><?php echo htmlspecialchars($errors['email'] ?? ''); ?></span>
                <div class="register-field">
                    <label for="mail">Email:</label>
                    <input type="email" id="mail" name="mail" value="<?php echo htmlspecialchars($user['mail'] ?? ''); ?>"
                        <?php echo isset($user['mail']) ? 'disabled' : 'required'; ?>
                    >
                </div>
                <button class="page-link slackey-regular" style="margin-top: 1rem;" type="submit">Submit</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</div>
