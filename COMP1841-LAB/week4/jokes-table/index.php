<?php
// Week 4 - Task 3: Output jokes with formatted date + images in an HTML table
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=COMP1841;charset=utf8mb4',
        'root',
        ''
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Select text, date and image columns
    $sql = 'SELECT id, joketext, jokedate, image FROM joke ORDER BY jokedate DESC';
    $jokes = $pdo->query($sql);

    $title = 'Joke list with dates and images';
} catch (PDOException $e) {
    $output = 'Unable to connect to the database server: ' . $e->getMessage() .
        ' in ' . $e->getFile() . ':' . $e->getLine();
}

include 'templates/jokes.html.php';
