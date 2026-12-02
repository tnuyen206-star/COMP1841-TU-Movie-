<?php
try {
    if (isset($_POST['joketext']) && trim($_POST['joketext']) !== '') {
        include __DIR__ . '/includes/DatabaseConnection.php';

        $sql = 'INSERT INTO joke (joketext, jokedate) VALUES (:joketext, CURDATE())';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', trim($_POST['joketext']));
        $stmt->execute();

        header('location: jokes.php');
        exit();
    }

    $title = 'Add a new joke';

    ob_start();
    include __DIR__ . '/templates/addjoke.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
