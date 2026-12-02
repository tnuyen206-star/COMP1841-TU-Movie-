<?php
require_once __DIR__.'/../includes/functions.php';
$pageTitle='Review moderation | TU';
$admin=require_admit();
$pendingStmt=db()->prepare('SELECT r.*, m.title AS movie_title FROM reviews r JOIN movies m ON m.id=r.movie_id WHERE r.status=? ORDER BY r.created_at DESC');
$pendingStmt->execute([REVIEW_PENDING]);
$pending=$pendingStmt->fetchAll();
$approvedStmt=db()->prepare('SELECT r.*, m.title AS movie_title FROM reviews r JOIN movies m ON m.id=r.movie_id WHERE r.status=? ORDER BY r.created_at DESC');
$approvedStmt->execute([REVIEW_APPROVED]);
$approved=$approvedStmt->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
    $action=trim($_POST['action']??'');
    if($id&&in_array($action,['approve','reject'],true)){
        if($action==='approve'){
            db()->prepare('UPDATE reviews SET status=? WHERE id=?')->execute([REVIEW_APPROVED,$id]);
            flash('notice','Review approved and published.');
        }else{
            db()->prepare('UPDATE reviews SET status=? WHERE id=?')->execute([REVIEW_REJECTED,$id]);
            flash('notice','Review rejected.');
        }
    }
    redirect('admin/reviews.php');
}
require __DIR__.'/../templates/header.php';
?>
<div class="admin-bar">
    <span>Review moderation</span>
    <a href="<?= url('admin/') ?>">← Dashboard</a>
</div>
<section class="content">
    <span class="eyebrow">Admit area</span>
    <h1 class="page-title">Pending reviews</h1>
    <p class="meta"><?= count($pending) ?> review(s) waiting for the admit to accept.</p>
    <?php if($pending): ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Movie</th>
                <th>Reviewer</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($pending as $review): ?>
            <tr>
                <td><strong><?= e($review['movie_title']) ?></strong></td>
                <td><?= e($review['reviewer']) ?></td>
                <td><?= e($review['rating']) ?>/5</td>
                <td><?= nl2br(e($review['comment'])) ?></td>
                <td><span class="status-badge <?= e($review['status']) ?>"><?= e($review['status']) ?></span></td>
                <td>
                    <div class="admin-actions">
                        <form method="post" style="display:inline">
                            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $review['id'] ?>">
                            <input type="hidden" name="action" value="approve">
                            <button class="button" type="submit">Approve</button>
                        </form>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $review['id'] ?>">
                            <input type="hidden" name="action" value="reject">
                            <button class="danger" type="submit">Reject</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p class="meta">No reviews are waiting for approval. Members can post reviews now.</p>
    <?php endif; ?>
    <h2 style="font-family:Georgia,serif;margin-top:46px">Approved reviews</h2>
    <?php if($approved): ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Movie</th>
                <th>Reviewer</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($approved as $review): ?>
            <tr>
                <td><strong><?= e($review['movie_title']) ?></strong></td>
                <td><?= e($review['reviewer']) ?></td>
                <td><?= e($review['rating']) ?>/5</td>
                <td><?= nl2br(e($review['comment'])) ?></td>
                <td><span class="status-badge approved"><?= e($review['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p class="meta">No approved reviews yet.</p>
    <?php endif; ?>
</section>
<?php require __DIR__.'/../templates/footer.php'; ?>
