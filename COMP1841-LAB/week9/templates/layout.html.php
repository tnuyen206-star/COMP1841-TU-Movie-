<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="jokes.css">
    <title><?= htmlspecialchars($title ?? 'Internet Joke Database', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
<header>
    <h1>Internet Joke Database</h1>
</header>
<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="jokes.php">Jokes List</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="admin/jokes.php">Admin</a></li>
        <?php if (isset($_SESSION['user'])): ?>
            <li><span class="user-greeting">👤 <?= htmlspecialchars($_SESSION['name'] ?? $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span></li>
            <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="registration.php">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main>
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= htmlspecialchars($_SESSION['message']['alert'] ?? 'info', ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($_SESSION['message']['text'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?= $output ?? '' ?>
</main>

<footer>
    &copy; InterNet Joke Database 2026
</footer>
</body>
</html>
