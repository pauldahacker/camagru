<header>
    <nav>
        <a class="site-title vast-shadow-regular" href="/">Camagru</a>

        <?php
            $username = null;
            if (is_array($user ?? null)) {
                $username = $user['username'] ?? null;
            } elseif (is_object($user ?? null)) {
                $username = $user->username ?? null;
            }
        ?>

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
