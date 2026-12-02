<?php
require_once __DIR__.'/includes/functions.php';
$user = current_user();
if (!$user) {
    flash('notice', 'Please log in to view your account.');
    redirect('login.php');
}
$sinceStmt = db()->prepare('SELECT created_at FROM users WHERE id = ?');
$sinceStmt->execute([(int)$user['id']]);
$memberSince = (string)$sinceStmt->fetchColumn();
$favorites = favorite_movies((int)$user['id']);
$pageTitle = 'My account | TU';
$active = 'account';
require __DIR__.'/templates/header.php';
?>
<section class="content account-page">
    <span class="eyebrow">My account</span>
    <h1 class="page-title">Hello, <?= e($user['username']) ?></h1>
    <div class="account-grid">
        <aside class="account-panel" aria-label="Account details">
            <div class="account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($user['username'], 0, 1))) ?></div>
            <h2><?= e($user['username']) ?></h2>
            <p class="meta"><?= e($user['email']) ?></p>
            <ul class="account-facts">
                <li><b>Role</b><span class="user-role-badge <?= e($user['role']) ?>"><?= e($user['role']) ?></span></li>
                <li><b>Member since</b><span><?= e(date('d M Y', strtotime($memberSince) ?: time())) ?></span></li>
                <li><b>Saved titles</b><span><?= count($favorites) ?></span></li>
            </ul>
            <a class="button" href="<?= url('logout.php') ?>">Log out →</a>
        </aside>
        <div class="account-favorites">
            <div class="section-heading">
                <div><span class="eyebrow">My watchlist</span><h2>My favorites</h2></div>
                <a href="<?= url('movies.php') ?>">Browse more →</a>
            </div>
            <?php if ($favorites): ?>
            <div class="movie-grid account-movie-grid" style="margin-top:22px">
                <?php
                $cardRedirect='account.php';
                foreach ($favorites as $m):
                    $meta=$m['genre_name'].' · '.$m['release_year'];
                    require __DIR__.'/templates/movie-card.php';
                endforeach;
                ?>
            </div>
            <?php else: ?>
            <div class="empty-favorites">
                <?= heart_icon() ?>
                <h3>No favorites yet</h3>
                <p class="meta">Tap the heart icon on any poster — or “Add to favorites” on a film’s page — and it will be saved here.</p>
                <a class="button" href="<?= url('movies.php') ?>">Explore films →</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require __DIR__.'/templates/footer.php'; ?>
