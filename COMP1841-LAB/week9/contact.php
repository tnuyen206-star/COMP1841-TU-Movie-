<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$title = 'Contact Us';

if (isset($_POST['message'])) {
    $senderName = trim($_POST['name'] ?? '');
    $senderEmail = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($message === '') {
        $_SESSION['error'] = 'Please enter a message before sending.';
        ob_start();
        include __DIR__ . '/templates/mailform.html.php';
        $output = ob_get_clean();
    } else {
        $to = 'admin@example.com';
        $subject = 'IJDB Contact Form Message' . ($senderName !== '' ? ' from ' . $senderName : '');
        $body = ($senderName !== '' ? "Name: $senderName\n" : '')
            . ($senderEmail !== '' ? "Email: $senderEmail\n\n" : '')
            . $message;
        $headers = $senderEmail !== '' && filter_var($senderEmail, FILTER_VALIDATE_EMAIL)
            ? "From: $senderEmail\r\nReply-To: $senderEmail"
            : 'From: noreply@example.com';

        @mail($to, $subject, $body, $headers);
        $output = '<div class="alert alert-success">Thank you for your message. It has been sent to the site administrator.</div>';
    }
} else {
    ob_start();
    include __DIR__ . '/templates/mailform.html.php';
    $output = ob_get_clean();
}

include __DIR__ . '/templates/layout.html.php';
