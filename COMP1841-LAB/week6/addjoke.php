<?php
try {
    if (isset($_POST['joketext']) && trim($_POST['joketext']) !== '') {
        include __DIR__ . '/includes/DatabaseConnection.php';

        // Week 6 part 2 (slide 3): hardcode authorid = 1 temporarily before dropdowns in Week 8
        $sql = 'INSERT INTO joke (joketext, jokedate, authorid)
                VALUES (:joketext, CURDATE(), 1)';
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
