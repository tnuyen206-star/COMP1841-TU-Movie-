<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Manage members | TU';
$admin = require_admit();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $targetId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $newStatus = trim($_POST['status'] ?? '');
    if ($targetId && in_array($newStatus, ['active', 'disabled'], true)) {
        if ($targetId === (int)$admin['id']) {
            flash('notice', 'Cannot disable the currently signed-in admit account.');
        } else {
            db()->prepare('UPDATE users SET status = ? WHERE id = ? AND role <> ?')
                ->execute([$newStatus, $targetId, ROLE_ADMIT]);
            flash('notice', $newStatus === 'disabled' ? 'Member account disabled.' : 'Member account re-activated.');
        }
    }
    redirect('admin/users.php');
}

$users = db()->query('SELECT id, username, email, role, status, created_at FROM users ORDER BY id ASC')->fetchAll();
require __DIR__ . '/../templates/header.php';
?>
<div class="admin-bar">
    <span>Member accounts</span>
    <a href="<?= url('admin/') ?>">← Dashboard</a>
</div>
<section class="content">
    <span class="eyebrow">Admit area</span>
    <h1 class="page-title">Manage member accounts</h1>
    <p class="meta">Activate or disable community member accounts. Disabled members cannot sign in or post reviews.</p>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td>#<?= (int)$u['id'] ?></td>
                <td><strong><?= e($u['username']) ?></strong></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['role']) ?></td>
                <td><span class="status-badge <?= e($u['status']) ?>"><?= e($u['status']) ?></span></td>
                <td><?= e($u['created_at']) ?></td>
                <td>
                    <?php if ($u['role'] !== ROLE_ADMIT): ?>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                            <?php if (($u['status'] ?? 'active') === 'active'): ?>
                                <input type="hidden" name="status" value="disabled">
                                <button class="danger" type="submit">Disable</button>
                            <?php else: ?>
                                <input type="hidden" name="status" value="active">
                                <button class="button" type="submit">Activate</button>
                            <?php endif; ?>
                        </form>
                    <?php else: ?>
                        <span class="meta">Protected admin</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/../templates/footer.php'; ?>
