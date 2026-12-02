<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../jokes.css">
    <title><?= htmlspecialchars($title ?? 'Admin Area - IJDB', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
<header id="admin">
    <h1>Internet Joke Database Admin Area</h1>
    <p class="admin-subtitle">Manage jokes, categories, and authors</p>
</header>
<nav>
    <ul>
        <li><a href="jokes.php">Jokes List</a></li>
        <li><a href="addjoke.php">Add a new joke</a></li>
        <li><a href="authors.php">Authors</a></li>
        <li><a href="../index.php">Public Site</a></li>
        <?php if (isset($_SESSION['user'])): ?>
            <li><span class="user-greeting">👤 <?= htmlspecialchars($_SESSION['name'] ?? $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span></li>
            <li><a href="../logout.php">Logout</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main>
    <?= $output ?? '' ?>
</main>

<footer>
    &copy; InterNet Joke Database 2026
</footer>
</body>
</html>
