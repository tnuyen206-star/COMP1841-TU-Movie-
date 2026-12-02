<?php
try {
    include __DIR__ . '/../includes/DatabaseConnection.php';
    include __DIR__ . '/../includes/DatabaseFunctions.php';

    if (isset($_POST['joketext'], $_POST['id'])) {
        updateJoke($pdo, (int) $_POST['id'], trim($_POST['joketext']));

        header('location: jokes.php');
        exit();
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        throw new RuntimeException('Invalid joke ID.');
    }

    $joke = getJoke($pdo, $id);
    if (!$joke) {
        throw new RuntimeException('Joke not found.');
    }

    $title = 'Edit joke - Admin Area';
    ob_start();
    include __DIR__ . '/../templates/editjoke.html.php';
    $output = ob_get_clean();
} catch (PDOException | RuntimeException $e) {
    $title = 'An error has occurred';
    $output = 'Unable to edit the joke: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}

include __DIR__ . '/../templates/admin_layout.html.php';
