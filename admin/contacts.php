<?php
require_once __DIR__ . '/../includes/functions.php';
$admin = require_admit();
$pageTitle = 'Member Contacts | TU';

$currentAdminEmail = get_admin_email();

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $deleteId = filter_input(INPUT_POST, 'delete_id', FILTER_VALIDATE_INT);
    if ($deleteId) {
        $stmt = db()->prepare('DELETE FROM contacts WHERE id = ?');
        $stmt->execute([$deleteId]);
        flash('notice', 'Contact message deleted.');
        redirect('admin/contacts.php');
    }
}

// Fetch all contacts
$contacts = db()->query('SELECT * FROM contacts ORDER BY created_at DESC')->fetchAll();
$totalCount = count($contacts);

require __DIR__ . '/../templates/header.php';
?>

<div class="admin-bar">
    <span>TU Movie Admin</span>
    <a href="<?= url('admin/') ?>">← Dashboard</a>
</div>

<section class="content" style="max-width: 1100px; margin: 0 auto; padding: 24px 20px 60px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
        <div>
            <span class="eyebrow">User Inquiries</span>
            <h1 class="page-title" style="margin-bottom: 6px;">Member Contact Messages</h1>
            <p class="meta">
                All inquiries sent via the Contact page are automatically forwarded to your linked real email: 
                <strong style="color: var(--gold);"><?= e($currentAdminEmail) ?></strong>.
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a class="button" href="email-settings.php" style="font-size: 13.5px; padding: 10px 18px;">Linked Email Settings ⚙</a>
        </div>
    </div>

    <?php if (empty($contacts)): ?>
        <div style="text-align: center; padding: 60px 20px; background: rgba(255,255,255,0.03); border-radius: 14px; border: 1px dashed var(--line);">
            <p style="font-size: 18px; color: var(--ink); margin-bottom: 8px;">No contact messages yet.</p>
            <p class="meta" style="margin-bottom: 20px;">When a member or visitor submits the contact form, their message will appear here and arrive at <strong><?= e($currentAdminEmail) ?></strong>.</p>
            <a class="button secondary" href="<?= url('contact.php') ?>" target="_blank">Test Contact Form ↗</a>
        </div>
    <?php else: ?>
        <div style="display: grid; gap: 18px;">
            <?php foreach ($contacts as $c): ?>
                <article style="background: rgba(255,255,255,0.04); border: 1px solid var(--line); border-radius: 14px; padding: 22px; transition: border-color 0.2s ease;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 14px;">
                        <div>
                            <strong style="font-size: 17px; color: var(--ink);"><?= e($c['name']) ?></strong>
                            <span style="color: var(--muted); font-size: 14px; margin-left: 8px;">&lt;<?= e($c['email']) ?>&gt;</span>
                            <div style="font-size: 12.5px; color: var(--muted); margin-top: 4px;">
                                <span>Sent: <?= e(date('F j, Y · H:i', strtotime($c['created_at']))) ?></span>
                                <span style="margin: 0 8px;">•</span>
                                <span>Forwarded to: <strong style="color: #fff;"><?= e($c['sent_to_email'] ?: $currentAdminEmail) ?></strong></span>
                                <span style="margin: 0 8px;">•</span>
                                <span class="hp-hero-badge" style="background: <?= ($c['delivery_status'] ?? '') === 'sent' ? 'rgba(76,175,80,0.2)' : 'rgba(231,185,103,0.18)' ?>; color: <?= ($c['delivery_status'] ?? '') === 'sent' ? '#4caf50' : 'var(--gold)' ?>; border-color: transparent;">
                                    <?= e(strtoupper($c['delivery_status'] ?? 'SAVED')) ?>
                                </span>
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <a class="button" href="mailto:<?= e($c['email']) ?>?subject=<?= urlencode('Re: [TU Movie] Your message to TU') ?>&body=<?= urlencode("\n\n--- In reply to your message ---\n" . $c['message']) ?>" style="font-size: 12.5px; padding: 7px 15px;">
                                Reply via Email ✉
                            </a>
                            <form method="post" onsubmit="return confirm('Delete this contact message?');" style="margin: 0;">
                                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="delete_id" value="<?= (int)$c['id'] ?>">
                                <button type="submit" class="button secondary" style="font-size: 12.5px; padding: 7px 15px; color: #ff6b6b;">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    <div style="background: rgba(0,0,0,0.25); border-radius: 8px; padding: 14px 16px; font-size: 14.5px; line-height: 1.6; color: rgba(255,255,255,0.9); white-space: pre-wrap; font-family: inherit;">
<?= e($c['message']) ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../templates/footer.php'; ?>
