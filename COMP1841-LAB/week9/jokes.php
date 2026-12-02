<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';
    include __DIR__ . '/includes/DatabaseFunctions.php';

    $jokes = allJokes($pdo);
    $totalJokes = totalJokes($pdo);

    $title = 'Joke list';

    ob_start();
    include __DIR__ . '/templates/public_jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
