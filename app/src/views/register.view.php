<?php if ($user): ?>
    <h2>You are already logged in!</h2>
    <p><?php echo "Welcome back, " . $user['username']; ?></p>
<?php elseif ($mailSent): ?>
    <h2>Registration Successful!</h2>
    <p>Please check your email and click the verification link to activate your account.</p>
<?php elseif ($errors['mail'] ?? false): ?>
    <h2>Registration Failed</h2>
    <p><?php echo $errors['mail']; ?></p>
    <p><a href="/register">Try again</a></p>
<?php else: ?>
    <h2>Register</h2>
    <form action="/register" method="post">
        <label for="mail">Email:</label>
        <input type="email" id="mail" name="mail">
        <span style="color: red;"><?php echo $errors['email'] ?? ''; ?></span><br>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username">
        <span style="color: red;"><?php echo $errors['username'] ?? ''; ?></span><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password">
        <span style="color: red;"><?php echo $errors['password'] ?? ''; ?></span><br>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="/login">Login here</a></p>
<?php endif; ?>
