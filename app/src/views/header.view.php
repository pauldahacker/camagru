<header>
    <nav>
        <a class="site-title vast-shadow-regular" href="/">Camagru</a>

        <?php
            $username = null;
            if (is_array($user ?? null)) {
                $username = $user['username'] ?? null;
            }
        ?>

        <?php if ($title !== 'Create Post'): ?>
            <a class="create-button vast-shadow-regular" href="/create">Create Post</a>
        <?php endif; ?>

        <div class="nav-actions">
            <?php if ($username): ?>
                <span class="welcome-text">Welcome, <?= htmlspecialchars($username) ?>!</span>
                <a class="nav-button vast-shadow-regular" href="/logout">Logout</a>
            <?php else: ?>
                <a class="nav-button vast-shadow-regular" href="/register">Register</a>
                <a class="nav-button vast-shadow-regular" href="/login">Login</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
