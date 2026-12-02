<?php
require_once __DIR__ . '/../includes/functions.php';
$admin = require_admit();
$pageTitle = 'Admin Email Settings | TU';

$currentAdminEmail = get_admin_email();
$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'update_admin_email') {
        $newEmail = trim($_POST['admin_email'] ?? '');
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid real email address.';
        } else {
            if (set_admin_email($newEmail)) {
                $currentAdminEmail = $newEmail;
                $successMessage = "Admin account has been linked to real email: $newEmail successfully!";
                flash('notice', $successMessage);
            } else {
                $errors[] = 'Could not update admin email in database.';
            }
        }
    } elseif ($action === 'send_test_email') {
        $testSubject = '[TU Movie] Test Email from TU System';
        $testBody = "Hello Admin,\n\nThis is a test email from your TU Movie application confirming that your admin account is successfully linked to:\n$currentAdminEmail\n\nSent at: " . date('Y-m-d H:i:s T') . "\n\nWhen members submit the Contact form, their inquiries will automatically arrive here.";
        
        $res = send_system_email($currentAdminEmail, $testSubject, $testBody, '', 'TU Admin System');
        if ($res['success']) {
            $successMessage = "Test email dispatched to $currentAdminEmail via {$res['method']}! Check your inbox (or spam folder).";
            flash('notice', $successMessage);
        } else {
            $errors[] = "Failed to dispatch test email: " . ($res['message'] ?? 'Unknown error');
        }
    } elseif ($action === 'update_smtp') {
        $enabled = isset($_POST['smtp_enabled']) ? '1' : '0';
        $host = trim($_POST['smtp_host'] ?? '');
        $port = trim($_POST['smtp_port'] ?? '587');
        $user = trim($_POST['smtp_user'] ?? '');
        $pass = trim($_POST['smtp_pass'] ?? '');
        $enc = trim($_POST['smtp_encryption'] ?? 'tls');
        $fromEmail = trim($_POST['smtp_from_email'] ?? '');

        set_system_setting('smtp_enabled', $enabled);
        set_system_setting('smtp_host', $host);
        set_system_setting('smtp_port', $port);
        set_system_setting('smtp_user', $user);
        if ($pass !== '') {
            set_system_setting('smtp_pass', $pass);
        }
        set_system_setting('smtp_encryption', $enc);
        set_system_setting('smtp_from_email', $fromEmail);

        $successMessage = 'SMTP delivery settings updated successfully!';
        flash('notice', $successMessage);
    }
}

// Read current SMTP settings
$smtpEnabled = get_system_setting('smtp_enabled', '0') === '1';
$smtpHost = get_system_setting('smtp_host', '');
$smtpPort = get_system_setting('smtp_port', '587');
$smtpUser = get_system_setting('smtp_user', '');
$smtpPass = get_system_setting('smtp_pass', '');
$smtpEnc  = get_system_setting('smtp_encryption', 'tls');
$smtpFrom = get_system_setting('smtp_from_email', '');

// Fetch recent email audit logs
$logs = [];
try {
    $logs = db()->query('SELECT * FROM email_logs ORDER BY created_at DESC LIMIT 8')->fetchAll();
} catch (Throwable $e) {}

require __DIR__ . '/../templates/header.php';
?>

<div class="admin-bar">
    <span>TU Movie Admin</span>
    <a href="<?= url('admin/') ?>">← Dashboard</a>
</div>

<section class="content" style="max-width: 900px; margin: 0 auto; padding: 24px 20px 60px;">
    <span class="eyebrow">Communication & Delivery</span>
    <h1 class="page-title">Linked Real Email & Delivery Settings</h1>
    <p class="meta">Manage the real email address linked to your Admin account. Member contact messages will automatically forward to this email.</p>

    <?php foreach ($errors as $err): ?>
        <p class="error"><?= e($err) ?></p>
    <?php endforeach; ?>

    <!-- CARD 1: Linked Admin Real Email -->
    <div style="background: rgba(255,255,255,0.04); border: 1px solid var(--line); border-radius: 14px; padding: 24px; margin-bottom: 28px;">
        <h2 style="font-size: 20px; margin: 0 0 10px; color: var(--gold); display: flex; align-items: center; gap: 8px;">
            <span>✉</span> Admin Linked Real Email
        </h2>
        <p style="font-size: 14px; color: var(--muted); margin-bottom: 18px;">
            Current linked address: <strong style="color: #fff; font-size: 15px;"><?= e($currentAdminEmail) ?></strong>
        </p>

        <form method="post" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 16px;">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="update_admin_email">
            <div style="flex: 1; min-width: 260px;">
                <label for="admin_email" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Update Real Email</label>
                <input id="admin_email" name="admin_email" type="email" required value="<?= e($currentAdminEmail) ?>" placeholder="e.g. your_real_name@gmail.com" style="width: 100%;">
            </div>
            <button type="submit" class="button" style="padding: 11px 22px;">Save linked email →</button>
        </form>

        <form method="post" style="display: inline-block;">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="send_test_email">
            <button type="submit" class="button secondary" style="font-size: 13px; padding: 8px 16px;">Send test email now ⚡</button>
        </form>
    </div>

    <!-- CARD 2: Delivery Engine (SMTP / PHP mail) -->
    <div style="background: rgba(255,255,255,0.04); border: 1px solid var(--line); border-radius: 14px; padding: 24px; margin-bottom: 28px;">
        <h2 style="font-size: 20px; margin: 0 0 10px; color: var(--ink);">
            Outgoing Mail Delivery Method
        </h2>
        <p style="font-size: 14px; color: var(--muted); margin-bottom: 18px;">
            By default, PHP <code>mail()</code> is used (suitable for live server / University I-Drive). If testing on localhost and you want direct delivery to your real Gmail/Outlook inbox, enable Direct SMTP below.
        </p>

        <form method="post" style="display: grid; gap: 14px;">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="update_smtp">

            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox" name="smtp_enabled" value="1" <?= $smtpEnabled ? 'checked' : '' ?> style="width: 18px; height: 18px;">
                <span style="font-weight: 700; color: var(--ink);">Enable Direct SMTP (e.g. Gmail / Outlook / Mailtrap)</span>
            </label>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-top: 6px;">
                <div>
                    <label for="smtp_host" style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;">SMTP Host</label>
                    <input id="smtp_host" name="smtp_host" value="<?= e($smtpHost) ?>" placeholder="e.g. smtp.gmail.com" style="width:100%;">
                </div>
                <div>
                    <label for="smtp_port" style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;">SMTP Port</label>
                    <input id="smtp_port" name="smtp_port" value="<?= e($smtpPort) ?>" placeholder="587 or 465" style="width:100%;">
                </div>
                <div>
                    <label for="smtp_encryption" style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;">Encryption</label>
                    <select id="smtp_encryption" name="smtp_encryption" style="width:100%;">
                        <option value="tls" <?= $smtpEnc === 'tls' ? 'selected' : '' ?>>STARTTLS (Port 587)</option>
                        <option value="ssl" <?= $smtpEnc === 'ssl' ? 'selected' : '' ?>>SSL (Port 465)</option>
                        <option value="none" <?= $smtpEnc === 'none' ? 'selected' : '' ?>>None (Port 25 / Localhost)</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                <div>
                    <label for="smtp_user" style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;">SMTP Username / Email</label>
                    <input id="smtp_user" name="smtp_user" type="email" value="<?= e($smtpUser) ?>" placeholder="your_email@gmail.com" style="width:100%;">
                </div>
                <div>
                    <label for="smtp_pass" style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;">SMTP Password / App Password</label>
                    <input id="smtp_pass" name="smtp_pass" type="password" value="<?= !empty($smtpPass) ? '••••••••••••' : '' ?>" placeholder="Google App Password (16 chars)" style="width:100%;">
                </div>
                <div>
                    <label for="smtp_from_email" style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;">Sender From Email</label>
                    <input id="smtp_from_email" name="smtp_from_email" type="email" value="<?= e($smtpFrom) ?>" placeholder="Optional custom from" style="width:100%;">
                </div>
            </div>

            <div style="margin-top: 10px;">
                <button type="submit" class="button">Save SMTP settings →</button>
            </div>
        </form>
    </div>

    <!-- CARD 3: Recent Dispatched Emails Audit Log -->
    <div style="background: rgba(255,255,255,0.04); border: 1px solid var(--line); border-radius: 14px; padding: 24px;">
        <h2 style="font-size: 20px; margin: 0 0 10px; color: var(--ink);">
            Recent Dispatched Emails (Coursework Audit Log)
        </h2>
        <p style="font-size: 13.5px; color: var(--muted); margin-bottom: 16px;">
            Every outgoing email (contact notification, test message) is recorded here with timestamp, delivery status, and recipient address.
        </p>

        <?php if (empty($logs)): ?>
            <p style="color: var(--muted); font-size: 14px;">No emails logged yet. When a member contacts you, it will appear here.</p>
        <?php else: ?>
            <table class="admin-table" style="font-size: 13px;">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Recipient</th>
                        <th>Subject</th>
                        <th>Method</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $l): ?>
                    <tr>
                        <td style="white-space: nowrap;"><?= e(date('M j, H:i', strtotime($l['created_at']))) ?></td>
                        <td><strong><?= e($l['recipient']) ?></strong></td>
                        <td><?= e($l['subject']) ?></td>
                        <td><code><?= e($l['method']) ?></code></td>
                        <td>
                            <span class="hp-hero-badge" style="background: <?= $l['status'] === 'sent' ? 'rgba(76,175,80,0.2)' : 'rgba(231,185,103,0.2)' ?>; color: <?= $l['status'] === 'sent' ? '#4caf50' : 'var(--gold)' ?>; border-color: transparent;">
                                <?= e(strtoupper($l['status'])) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../templates/footer.php'; ?>
