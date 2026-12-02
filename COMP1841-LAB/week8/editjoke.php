<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';

    if (isset($_POST['joketext'], $_POST['id'])) {
        $sql = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', trim($_POST['joketext']));
        $stmt->bindValue(':id', (int) $_POST['id'], PDO::PARAM_INT);
        $stmt->execute();

        header('location: jokes.php');
        exit();
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        throw new RuntimeException('Invalid joke ID.');
    }

    $stmt = $pdo->prepare('SELECT id, joketext FROM joke WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $joke = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$joke) {
        throw new RuntimeException('Joke not found.');
    }

    $title = 'Edit joke';
    ob_start();
    include __DIR__ . '/templates/editjoke.html.php';
    $output = ob_get_clean();
} catch (PDOException | RuntimeException $e) {
    $title = 'An error has occurred';
    $output = 'Unable to edit the joke: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}

include __DIR__ . '/templates/layout.html.php';
