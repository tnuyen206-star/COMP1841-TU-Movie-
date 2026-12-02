<?php
require_once __DIR__.'/../includes/functions.php';
$pageTitle='Admin | TU';
$admin=require_admit();
$count=(int)db()->query('SELECT COUNT(*) FROM movies')->fetchColumn();
$contactCount=(int)db()->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
$pendingStmt=db()->prepare('SELECT COUNT(*) AS total FROM reviews WHERE status=?');
$pendingStmt->execute([REVIEW_PENDING]);
$pendingCount=(int)$pendingStmt->fetchColumn();
require __DIR__.'/../templates/header.php';
?>
<div class="admin-bar">
    <span>TU Movie admin</span>
    <a href="<?= url() ?>">View site ↗</a>
</div>
<section class="content">
    <span class="eyebrow">Dashboard</span>
    <h1 class="page-title">Manage content</h1>
    <p>There are <?= $count ?> films and <?= $contactCount ?> contact messages.</p>
    <p>
        <a class="button" href="movies.php">Manage films →</a>
        <a class="button" href="movie-form.php">Add a film +</a>
        <a class="button" href="reviews.php">Moderate reviews (<?= $pendingCount ?> pending) →</a>
        <a class="button" href="users.php">Manage members →</a>
        <a class="button" href="contacts.php">View contacts (<?= $contactCount ?>) →</a>
        <a class="button" href="email-settings.php">Email Settings ⚙</a>
    </p>
</section>
<?php require __DIR__.'/../templates/footer.php'; ?>
