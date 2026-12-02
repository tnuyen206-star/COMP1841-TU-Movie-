<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';

    $sql = 'SELECT joke.id, joke.joketext, joke.jokedate, joke.authorid,
                   author.`name`, author.email
            FROM joke
            INNER JOIN author ON joke.authorid = author.id
            ORDER BY joke.jokedate DESC';
    $result = $pdo->query($sql);
    $jokes = $result->fetchAll(PDO::FETCH_ASSOC);

    $title = 'Joke list';

    ob_start();
    include __DIR__ . '/templates/jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
