<?php
require_once __DIR__.'/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('movies.php'); }
verify_csrf();
$redirectTo = local_redirect_path($_POST['redirect'] ?? null, 'movies.php');
$user = current_user();
if (!$user) { flash('notice', 'Please log in to save favorites.'); redirect('login.php'); }
$movieId = filter_input(INPUT_POST, 'movie_id', FILTER_VALIDATE_INT);
if ($movieId) {
    $check = db()->prepare('SELECT id FROM movies WHERE id = ?');
    $check->execute([$movieId]);
    if ($check->fetch()) {
        $added = toggle_favorite((int)$user['id'], $movieId);
        flash('notice', $added ? 'Saved to your favorites.' : 'Removed from your favorites.');
    }
}
redirect($redirectTo);
