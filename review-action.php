<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('movies.php');
}

verify_csrf();
$user = require_member();

$reviewId = filter_input(INPUT_POST, 'review_id', FILTER_VALIDATE_INT);
$movieId = filter_input(INPUT_POST, 'movie_id', FILTER_VALIDATE_INT);
$action = trim($_POST['action'] ?? '');

if (!$reviewId || !$movieId || !in_array($action, ['update', 'delete'], true)) {
    http_response_code(400);
    exit('Invalid review action request.');
}

// Strict server-side ownership verification (prevents IDOR tampering)
$stmt = db()->prepare('SELECT id, user_id, status FROM reviews WHERE id = ? AND movie_id = ?');
$stmt->execute([$reviewId, $movieId]);
$review = $stmt->fetch();

if (!$review || (int)($review['user_id'] ?? 0) !== (int)$user['id']) {
    http_response_code(403);
    exit('Access denied: you may only modify or delete your own reviews.');
}

if ($action === 'delete') {
    $del = db()->prepare('DELETE FROM reviews WHERE id = ? AND user_id = ?');
    $del->execute([$reviewId, (int)$user['id']]);
    flash('notice', 'Your review has been deleted.');
    redirect('movie.php?id=' . $movieId . '#reviews');
}

if ($action === 'update') {
    $rating = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    if ($rating < 1 || $rating > 5 || strlen($comment) < 5) {
        flash('notice', 'Please enter a rating (1-5) and at least 5 characters.');
        redirect('movie.php?id=' . $movieId . '#reviews');
    }
    $upd = db()->prepare('UPDATE reviews SET rating = ?, comment = ? WHERE id = ? AND user_id = ?');
    $upd->execute([$rating, $comment, $reviewId, (int)$user['id']]);
    flash('notice', 'Your review has been updated.');
    redirect('movie.php?id=' . $movieId . '#reviews');
}
