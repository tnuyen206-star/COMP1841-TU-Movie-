<?php
try {
    if (isset($_POST['id'])) {
        include __DIR__ . '/../includes/DatabaseConnection.php';
        include __DIR__ . '/../includes/DatabaseFunctions.php';

        deleteJoke($pdo, (int) $_POST['id']);
    }

    header('location: jokes.php');
    exit();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Unable to delete joke: ' . $e->getMessage();
    include __DIR__ . '/../templates/admin_layout.html.php';
}
