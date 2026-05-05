<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Camagru</title>
    </head>
    <body>
        <?php if ($user): ?>
            <h1>You are already logged in!</h1>
            <p><?php echo "Welcome back, " . $user['username']; ?></p>
            <p><a href="/">Go to home</a></p>
        <?php else: ?>
            <h1>Think you have an account? Login here</h1>
            <form action="/login" method="post">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username">
                <span style="color: red;"><?php echo $errors['username'] ?? ''; ?></span><br>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password">
                <span style="color: red;"><?php echo $errors['password'] ?? ''; ?></span><br>
                <button type="submit">Login</button>
            </form>
            <p>Don't have an account? <a href="/register">Register here</a></p>
        <?php endif; ?>
    </body>

</html>