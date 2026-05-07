<header>
    <nav>
        <a href="/">Home</a>
        <?php if ($user): ?>
            <span>Welcome, <?= htmlspecialchars($user['username']) ?>!</span>
            <a href="/logout">Logout</a>
        <?php else: ?>
            <a href="/register">Register</a>
            <a href="/login">Login</a>
        <?php endif; ?>
    </nav>
</header>
