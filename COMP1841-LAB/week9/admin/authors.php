<?php
try {
    include __DIR__ . '/../includes/DatabaseConnection.php';
    include __DIR__ . '/../includes/DatabaseFunctions.php';

    if (isset($_POST['delete_id'])) {
        deleteAuthor($pdo, (int) $_POST['delete_id']);

        header('location: authors.php');
        exit();
    }

    if (isset($_POST['name']) && trim($_POST['name']) !== '') {
        insertAuthor($pdo, trim($_POST['name']), trim($_POST['email'] ?? ''));

        header('location: authors.php');
        exit();
    }

    $authors = allAuthorsWithCount($pdo);

    $title = 'Authors - Admin Area';

    ob_start();
    include __DIR__ . '/../templates/authors.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
}

include __DIR__ . '/../templates/admin_layout.html.php';
