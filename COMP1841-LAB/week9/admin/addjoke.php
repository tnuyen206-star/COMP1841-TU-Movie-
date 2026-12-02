<?php
try {
    include __DIR__ . '/../includes/DatabaseConnection.php';
    include __DIR__ . '/../includes/DatabaseFunctions.php';

    if (isset($_POST['joketext']) && trim($_POST['joketext']) !== '') {
        insertJoke(
            $pdo,
            trim($_POST['joketext']),
            (int) ($_POST['authorid'] ?? 0),
            (int) ($_POST['categoryid'] ?? 0)
        );

        header('location: jokes.php');
        exit();
    }

    $authors = allAuthors($pdo);
    $categories = allCategories($pdo);

    $title = 'Add a new joke - Admin Area';

    ob_start();
    include __DIR__ . '/../templates/addjoke.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
}

include __DIR__ . '/../templates/admin_layout.html.php';
