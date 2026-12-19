<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>
    <link href="/Assets/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <main class="auth-page">
        <div id="register-form" class="auth-card">
            <h3 class="auth-title">Register</h3>
            <p class="auth-subtitle">Create an account to get started.</p>

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" placeholder="Username" autocomplete="username">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Password" autocomplete="new-password">
            </div>

            <div class="actions">
                <button id="login_btn" class="btn" type="button" onclick="doRegister()">Create Account</button>
            </div>

            <p class="auth-footer">
                Do you have an account? <a href="/login">Log in here</a>
            </p>
        </div>
    </main>

    <script src="/Assets/register.js"></script>
</body>
</html>