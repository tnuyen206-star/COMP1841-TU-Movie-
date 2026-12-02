<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=COMP1841;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Không thể kết nối đến cơ sở dữ liệu: ' . $e->getMessage();
    exit();
}
