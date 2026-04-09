<?php
session_start();
require_once __DIR__ . '/auth/csrf.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Event Reminder</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

    <div class="auth-container">
        <form action="auth/login_action.php" method="POST" class="auth-form">
            <h2>Welcome Back</h2>
            <p class="subtitle">Sign in to manage your events and reminders</p>

            <?php echo csrf_input(); ?>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Sign In</button>

            <div class="bottom-link">
                Don't have an account? <a href="register.php">Create one now</a>
            </div>
        </form>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
