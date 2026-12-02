<?php
require_once __DIR__.'/../includes/functions.php';
$admin=require_admit();
$movies=movie_query();
$pageTitle='Manage films | TU';
require __DIR__.'/../templates/header.php';
?>
<div class="admin-bar">
    <span>TU Movie admin</span>
    <a href="<?= url('admin/') ?>">← Dashboard</a>
</div>
<section class="content">
    <div class="section-heading">
        <h1 class="page-title">Film library</h1>
        <a class="button" href="movie-form.php">Add film +</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Poster</th>
                <th>Title</th>
                <th>Classification</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($movies as $m): ?>
            <tr>
                <td><img src="<?= e($m['image_url']) ?>" alt=""></td>
                <td>
                    <strong><?= e($m['title']) ?></strong><br>
                    <span class="meta"><?= e($m['release_year']) ?> · <?= e($m['country_name']) ?></span>
                </td>
                <td>
                    <?= e($m['genre_name']) ?><br>
                    <span class="meta"><?= e($m['type']) ?></span>
                </td>
                <td>
                    <div class="admin-actions">
                        <a href="movie-form.php?id=<?= $m['id'] ?>">Edit</a>
                        <form method="post" action="delete-movie.php" onsubmit="return confirm('Delete this film?')">
                            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <button class="danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__.'/../templates/footer.php'; ?>
