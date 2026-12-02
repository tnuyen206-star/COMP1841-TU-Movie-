<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';

    // Xử lý nút Delete Author gửi lên bằng POST
    // Nhờ ON DELETE CASCADE, các joke của tác giả này cũng bị xoá luôn
    // (referential integrity - slide 15-17)
    if (isset($_POST['delete_id'])) {
        $sql = 'DELETE FROM author WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', (int) $_POST['delete_id'], PDO::PARAM_INT);
        $stmt->execute();

        header('location: authors.php');
        exit();
    }

    // Xử lý form thêm tác giả mới
    if (isset($_POST['name']) && trim($_POST['name']) !== '') {
        $sql = 'INSERT INTO author (name, email) VALUES (:name, :email)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':name', trim($_POST['name']));
        $stmt->bindValue(':email', trim($_POST['email'] ?? ''));
        $stmt->execute();

        header('location: authors.php');
        exit();
    }

    // Danh sách tác giả kèm số joke của mỗi người
    $sql = 'SELECT author.id, author.name, author.email, COUNT(joke.id) AS joke_count
            FROM author
            LEFT JOIN joke ON joke.authorid = author.id
            GROUP BY author.id, author.name, author.email
            ORDER BY author.name';
    $result = $pdo->query($sql);
    $authors = $result->fetchAll(PDO::FETCH_ASSOC);

    $title = 'Authors';

    ob_start();
    include __DIR__ . '/templates/authors.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
