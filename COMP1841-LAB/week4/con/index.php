<?php

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=COMP1841;charset=utf8mb4',
        'root',
        ''
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $output = 'Database connection established.';
} catch (PDOException $e) {
    $output = 'Unable to connect to the database server.';
}

include 'templates/output.html.php';
