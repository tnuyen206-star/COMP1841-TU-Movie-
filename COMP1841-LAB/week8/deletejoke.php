<?php
try {
    if (isset($_POST['id'])) {
        include __DIR__ . '/includes/DatabaseConnection.php';

        $sql = 'DELETE FROM joke WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', (int) $_POST['id'], PDO::PARAM_INT);
        $stmt->execute();
    }

    header('location: jokes.php');
    exit();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Unable to delete joke: ' . $e->getMessage();
    include __DIR__ . '/templates/layout.html.php';
}
