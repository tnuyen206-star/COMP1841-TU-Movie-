<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user'])) {
    header('location: index.php');
    exit();
}

$title = 'Login - Internet Joke Database';

ob_start();
include __DIR__ . '/templates/login.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/layout.html.php';
