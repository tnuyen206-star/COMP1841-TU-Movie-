<?php
session_start();
require_once __DIR__ . '/conn.php';

if (isset($_POST['register'])) {
    if ($_POST['firstname'] != '' && $_POST['lastname'] != '' && $_POST['username'] != '' && $_POST['password'] != '') {
        try {
            $firstname = trim($_POST['firstname']);
            $lastname = trim($_POST['lastname']);
            $username = trim($_POST['username']);
            $password = $_POST['password'];

            $check = $conn->prepare('SELECT COUNT(*) FROM `member` WHERE `username` = :username');
            $check->execute([':username' => $username]);
            if ($check->fetchColumn() > 0) {
                $_SESSION['error'] = "Username '$username' already exists! Please choose another.";
                header('location: registration.php');
                exit();
            }

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = 'INSERT INTO `member` (firstname, lastname, username, `password`)
                    VALUES (:firstname, :lastname, :username, :password)';
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':firstname' => $firstname,
                ':lastname'  => $lastname,
                ':username'  => $username,
                ':password'  => $password,
            ]);

            $_SESSION['message'] = ['text' => 'User successfully created. Please log in.', 'alert' => 'info'];
            $_SESSION['success'] = 'User successfully created. Please log in.';
            $conn = null;

            header('location: login.php');
            exit();
        } catch (PDOException $e) {
            $_SESSION['error'] = 'Database error: ' . $e->getMessage();
            header('location: registration.php');
            exit();
        }
    } else {
        $_SESSION['error'] = 'Please fill up all required fields!';
        header('location: registration.php');
        exit();
    }
} else {
    header('location: registration.php');
    exit();
}
