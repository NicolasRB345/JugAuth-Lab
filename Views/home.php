<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="/Assets/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <main class="auth-page">
        <div id="home" class="auth-card">
            <h3 class="auth-title">Home</h3>
            <p class="auth-subtitle">
                Hello, <strong class="username"><?php echo htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>!
            </p>

            <p class="status">You are logged in.</p>

            <div class="actions">
                <a class="btn btn-secondary" href="/change-password">Change password</a>
                <a class="btn btn-secondary" href="/login">Quit</a>
            </div>
        </div>
    </main>
</body>
</html>