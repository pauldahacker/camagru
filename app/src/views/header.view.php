<header>
    <nav>
        <a class="site-title vast-shadow-regular" href="/">Camagru</a>

        <?php if ($title !== 'Create Post'): ?>
            <a class="create-button vast-shadow-regular" href="/create">Create Post</a>
        <?php endif; ?>

        <div class="nav-actions">
            <?php if ($user): ?>
                <a class="nav-button vast-shadow-regular" href="/logout">Logout</a>
                <a class="settings-button" href="/settings"><img src="/png/settings.png" alt="Settings"></a>
            <?php else: ?>
                <a class="nav-button vast-shadow-regular" href="/register">Register</a>
                <a class="nav-button vast-shadow-regular" href="/login">Login</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
