<div class="centered-section">
    <h2>Settings</h2>
    <?php if (!empty($errors['not_logged_in'])): ?>
        <p class="regular-error"><?php echo htmlspecialchars($errors['not_logged_in']); ?></p>
    <?php else: ?>
        <span class="regular-error"><?php echo htmlspecialchars($errors['no_changes'] ?? ''); ?></span>
            <form action="/settings" method="post" id="settings-form">
                <p>Your username:</p>
                <span class="regular-error"><?php echo htmlspecialchars($errors['username'] ?? ''); ?></span>
                <div class="field-with-action">
                    <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    <button type="button" class="edit-toggle" data-target="username"><img src="/png/edit.png" alt="Edit username"></button>
                </div>

                <p>Your email:</p>
                <span class="regular-error"><?php echo htmlspecialchars($errors['mail'] ?? ''); ?></span>
                <div class="field-with-action">
                    <input type="email" name="mail" value="<?php echo htmlspecialchars($user['mail']); ?>" disabled>
                    <button type="button" class="edit-toggle" data-target="mail"><img src="/png/edit.png" alt="Edit email"></button>
                </div>

                <div style="margin-top:1rem;">
                    <button class="page-link slackey-regular" type="submit">Save changes</button>
                </div>

                <a href="/recover" class="change-password slackey-regular" style="margin-top: 2rem;">I want to change my password</a>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">

        </form>

        <form action="/settings" method="post" class="notify-form">
            <input type="hidden" name="form" value="notifications">
            <label class="notify-label">
                <input type="checkbox" name="notify_comments" value="1" <?= $notifyComments ? 'checked' : '' ?>>
                Email me when someone comments on my pictures
            </label>
            <button class="page-link slackey-regular" type="submit">Save preference</button>
            <?php if (!empty($_GET['saved'])): ?>
                <p>Preference saved.</p>
            <?php endif; ?>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
        </form>
        <script src="/js/settings.js"></script>
    <?php endif; ?>
</div>
