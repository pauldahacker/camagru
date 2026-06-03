<div class="centered-section">
<h2>Verify Email</h2>
<?php if ($error): ?>
    <p class="regular-error"><?php echo htmlspecialchars($error); ?></p>
<?php else: ?>
    <p>Your email has been verified! You can now log in.</p>
<?php endif; ?>
</div>
