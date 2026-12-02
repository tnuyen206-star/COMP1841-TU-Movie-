<?php
// Week 4 - Task 2: Connect with PDO and SELECT data from joke table (Slides 35-39)
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=COMP1841;charset=utf8mb4',
        'root',
        ''
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Simple SELECT query - written in plain SQL as a PHP string
    $sql = 'SELECT joketext FROM joke';
    // query() returns a PDOStatement object (result set)
    $jokes = $pdo->query($sql);

    $title = 'Joke list';
} catch (PDOException $e) {
    // Optional detailed error help: file + line number
    $output = 'Unable to connect to the database server: ' . $e->getMessage() .
        ' in ' . $e->getFile() . ':' . $e->getLine();
}

include 'templates/jokes.html.php';
