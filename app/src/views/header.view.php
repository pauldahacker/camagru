<header>
    <nav>
        <a class="site-title vast-shadow-regular" href="/">Camagru</a>

        <a class="create-button vast-shadow-regular <?= $title === 'Create Post' ? 'hidden' : '' ?>" href="/create">Create Post</a>

        <div class="nav-actions">
            <?php if ($user): ?>
                <form action="/logout" method="POST">
                    <button class="nav-button vast-shadow-regular" type="submit">Logout</button>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
                </form>
                <a class="settings-button" href="/settings"><img src="/png/settings.png" alt="Settings"></a>
            <?php else: ?>
                <a class="nav-button vast-shadow-regular" href="/register">Register</a>
                <a class="nav-button vast-shadow-regular" href="/login">Login</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
