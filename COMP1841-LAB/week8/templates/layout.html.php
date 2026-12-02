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
        <li><a href="addjoke.php">Add a new joke</a></li>
        <li><a href="authors.php">Authors</a></li>
    </ul>
</nav>

<main>
    <?= $output ?? '' ?>
</main>

<footer>
    &copy; IJDB 2026
</footer>
</body>
</html>
