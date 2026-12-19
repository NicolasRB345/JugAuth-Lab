<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="/Assets/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <main class="auth-page">
        <div id="login-form" class="auth-card">
            <h3 class="auth-title">Login</h3>
            <p class="auth-subtitle">Enter your credentials to continue.</p>

            <?php if (!empty($_SESSION['flag'])) {
                echo '<div class="alert alert-success" role="alert">You captured the flag:'
                   . '<span class="flag">' . htmlspecialchars($_SESSION['flag'], ENT_QUOTES, 'UTF-8') . '</span></div>';
                unset($_SESSION['flag']); // aparece só uma vez
            } ?>

            <?php if ($_GET['msg']){echo '<div class="alert" role="alert">' . $_GET['msg'] . '</div>';}?>

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" placeholder="Username" autocomplete="username">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Password" autocomplete="current-password">
            </div>

            <div class="actions">
                <button id="login_btn" class="btn" type="button" onclick="doLogin()">Login</button>
            </div>

            <p class="auth-footer">
                Don't you have an account? <a href="/register">Register here</a>
            </p>
        </div>
    </main>

    <script src="/Assets/login.js"></script>
</body>
</html>