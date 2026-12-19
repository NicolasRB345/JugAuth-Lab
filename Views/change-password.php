<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link href="/Assets/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <main class="auth-page">
        <div class="auth-card">
            <h3 class="auth-title">Change password</h3>
            <p class="auth-subtitle">Enter your username and choose a new password.</p>

            <div class="field">
                <label for="username">Username</label>
                <input id="username" type="text" placeholder="Username" autocomplete="username">
            </div>

            <div class="field">
                <label for="password">New password</label>
                <input id="password" type="password" placeholder="New password" autocomplete="new-password">
            </div>

            <div class="actions">
                <button class="btn" type="button" onclick="doChangePassword()">Update Password</button>
            </div>

            <p class="auth-footer">
                <a href="/">Back to home</a>
            </p>
        </div>
    </main>

    <script src="/Assets/change-password.js"></script>
</body>
</html>