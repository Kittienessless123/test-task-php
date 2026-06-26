<?php
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - User Admin</title>
    <link rel="stylesheet" href="/css/index.css">
</head>

<body>
    <main class="main">
        <div class="login-container">
            <div class="hero">
                <h1 class="main-title">Sign in</h1>
                <p class="subtitle">Enter your credentials to access the admin panel</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="/?action=login">
                <div class="input">
                    <input type="text" name="login" placeholder="Username" required>
                </div>
                <div class="input">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit">Sign In</button>
              
            </form>
        </div>
    </main>
</body>

</html>