<?php if ($user): ?>
    <h2><?php echo "Welcome to Camagru, " . $user['username'] . "!"; ?></h2>
    <p>You are logged in.</p>
    <a href="/logout"><button>Logout</button></a>
<?php else: ?>
    <h2>Welcome to Camagru!</h2>
<?php endif; ?>
