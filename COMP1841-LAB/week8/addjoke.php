<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';

    // Nếu form được gửi lên thì thêm joke mới vào DB
    if (isset($_POST['joketext']) && trim($_POST['joketext']) !== '') {
        $sql = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid)
                VALUES (:joketext, CURDATE(), :authorid, :categoryid)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', trim($_POST['joketext']));
        $stmt->bindValue(':authorid', (int) ($_POST['authorid'] ?? 0), PDO::PARAM_INT);
        $stmt->bindValue(':categoryid', (int) ($_POST['categoryid'] ?? 0), PDO::PARAM_INT);
        $stmt->execute();

        header('location: jokes.php');
        exit();
    }

    // Lấy danh sách tác giả và category để đổ vào dropdown động.
    $authors = $pdo->query('SELECT id, name FROM author ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    $categories = $pdo->query('SELECT id, categoryName FROM category ORDER BY categoryName')->fetchAll(PDO::FETCH_ASSOC);

    $title = 'Add a new joke';

    ob_start();
    include __DIR__ . '/templates/addjoke.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
