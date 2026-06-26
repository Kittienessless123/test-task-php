<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Admin Panel</title>
    <link rel="stylesheet" href="/css/index.css">
</head>

<body>
    <header class="header">
        <div class="container">
            <h1>📋 User Admin</h1>
            <?php if (isset($_SESSION['user'])): ?>
                <nav>
                    <a href="/?action=logout" class="logout-btn">Log out</a>
                </nav>
            <?php endif; ?>
        </div>
    </header>

    <main class="main">
        <div class="container">