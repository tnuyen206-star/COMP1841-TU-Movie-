<?php
session_start();
require_once __DIR__ . '/conn.php';

if (isset($_POST['login'])) {
    if ($_POST['username'] !== '' && $_POST['password'] !== '') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $sql = 'SELECT * FROM `member` WHERE `username` = :username';
        $stmt = $conn->prepare($sql);
        $stmt->execute([':username' => $username]);
        $fetch = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fetch && ($fetch['password'] === $password || password_verify($password, $fetch['password']))) {
            $_SESSION['user'] = $fetch['mem_id'];
            $_SESSION['mem_id'] = $fetch['mem_id'];
            $_SESSION['username'] = $fetch['username'];
            $_SESSION['firstname'] = $fetch['firstname'];
            $_SESSION['lastname'] = $fetch['lastname'];

            $fullName = trim($fetch['firstname'] . ' ' . $fetch['lastname']);
            $_SESSION['name'] = !empty($fullName) ? $fullName : $fetch['username'];

            $_SESSION['message'] = [
                'text' => 'Welcome, ' . $_SESSION['name'] . '!',
                'alert' => 'info',
            ];
            $_SESSION['success'] = 'Welcome back, ' . $_SESSION['name'] . '!';

            $conn = null;
            header('location: index.php');
            exit();
        } else {
            $_SESSION['error'] = 'Invalid username or password!';
            header('location: login.php');
            exit();
        }
    } else {
        $_SESSION['error'] = 'Please complete all required fields!';
        header('location: login.php');
        exit();
    }
} else {
    header('location: login.php');
    exit();
}
