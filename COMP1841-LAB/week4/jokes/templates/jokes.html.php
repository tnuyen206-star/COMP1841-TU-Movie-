<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') : 'Jokes'; ?></title>
</head>
<body>
    <h1>Joke list</h1>

    <?php if (isset($output)): ?>
        <p><?php echo htmlspecialchars($output, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php else: ?>
        <p>Here are all the jokes in the database:</p>

        <?php foreach ($jokes as $joke): ?>
            <blockquote>
                <p><?php echo htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8'); ?></p>
            </blockquote>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="../con/">Back to connection test</a></p>
</body>
</html>
