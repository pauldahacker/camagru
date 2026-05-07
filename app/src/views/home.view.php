<?php if ($user): ?>
    <h1><?php echo "Welcome to Camagru, " . $user['username'] . "!"; ?></h1>
    <p>You are logged in.</p>
    <a href="/logout"><button>Logout</button></a>
<?php else: ?>
    <h1>Welcome to Camagru boss!</h1>
    <a href="/register"><button>Register</button></a>
    <a href="/login"><button>Login</button></a>
<?php endif; ?>
