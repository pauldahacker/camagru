<?php if ($user): ?>
    <h2>You are already logged in!</h2>
    <p><?php echo "Welcome back, " . $user['username']; ?></p>
    <p><a href="/">Go to home</a></p>
<?php else: ?>
    <h2>Think you have an account? Login here</h2>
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
