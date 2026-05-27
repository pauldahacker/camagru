<div class="centered-section">
<h2>Verify Account</h2>
<?php if ($error === 'already_verified'): ?>
    <p>Your account is already verified.</p>
<?php elseif ($error === 'invalid_code'): ?>
    <p>The verification code is invalid or has already been used.</p>
<?php elseif ($error === 'no_code'): ?>
    <p>Forbidden.</p>
<?php elseif ($error === 'verification_failed'): ?>
    <p>Verification failed. Please try again later.</p>
<?php else: ?>
    <p>Your account has been verified! You can now log in.</p>
<?php endif; ?>
</div>
