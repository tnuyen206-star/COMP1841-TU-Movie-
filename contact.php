<?php
require_once __DIR__.'/includes/functions.php';

// Allow clearing contact cookie
if (isset($_GET['clear_cookie'])) {
    clear_contact_cookie();
    flash('notice', 'Your contact details cookie has been removed.');
    redirect('contact.php');
}

$errors=[];
$currentUser = current_user();
$contactCookie = get_contact_cookie();
$name = $currentUser ? ($currentUser['username'] ?? '') : ($contactCookie['name'] ?? '');
$email = $currentUser ? ($currentUser['email'] ?? '') : ($contactCookie['email'] ?? '');
$rememberMe = true;
$message = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $name=trim($_POST['name']??'');
    $email=trim($_POST['email']??'');
    $message=trim($_POST['message']??'');
    $rememberMe = !empty($_POST['remember_me']);

    if(strlen($name)<2)$errors[]='Please enter your name.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Please enter a valid email address.';
    if(strlen($message)<10)$errors[]='Your message needs at least 10 characters.';

    if(!$errors){
        // Automatically set contact cookie when user clicks Send message!
        if ($rememberMe || can_use_functional_cookies()) {
            set_contact_cookie($name, $email, $message);
        } else {
            clear_contact_cookie();
        }

        $adminEmail = get_admin_email();
        $mailResult = send_contact_notification($name, $email, $message);

        $stmt = db()->prepare('INSERT INTO contacts (name, email, message, sent_to_email, delivery_status, delivery_note) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $name,
            $email,
            $message,
            $adminEmail,
            $mailResult['success'] ? 'sent' : 'saved',
            $mailResult['message'] ?? ''
        ]);

        flash('notice', 'Thanks! Your message has been delivered to administrator (' . $adminEmail . '). 🍪 Your sender details (' . e($name) . ', ' . e($email) . ') have been saved in browser cookies for quick sending next time!');
        redirect('contact.php');
    }
}
$pageTitle='Contact | TU';
require __DIR__.'/templates/header.php';
?>
<section class="form-wrap">
    <span class="eyebrow">We would love to hear from you</span>
    <h1>Contact TU</h1>
    <p class="meta">Send a question, suggestion or film request to our team.</p>

    <?php if ($contactCookie && !$currentUser): ?>
    <div class="cookie-notice-box" style="margin-bottom: 22px; padding: 12px 18px; border-radius: 12px; background: rgba(230, 184, 92, 0.08); border: 1px solid rgba(230, 184, 92, 0.28); display: flex; align-items: center; justify-content: space-between; gap: 14px;">
        <div style="font-size: 13.5px; color: var(--text,#ffffff); line-height: 1.45;">
            🍪 <strong>Welcome back, <?= e($contactCookie['name']) ?>!</strong> Your details are pre-filled from your browser cookie (Last sent on <?= e($contactCookie['sent_at'] ?? 'recently') ?>).
        </div>
        <a href="contact.php?clear_cookie=1" style="font-size: 12px; color: var(--gold,#e6b85c); text-decoration: underline; white-space: nowrap;">Clear cookie</a>
    </div>
    <?php endif; ?>

    <?php foreach($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>
    <form method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <label for="name">Full name</label>
        <input id="name" name="name" required minlength="2" value="<?= e($name) ?>">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required value="<?= e($email) ?>">
        <label for="message">Message</label>
        <textarea id="message" name="message" required minlength="10"><?= e($message) ?></textarea>
        <label class="cookie-checkbox" style="display:flex;align-items:center;gap:10px;margin:14px 0 20px;font-size:14px;color:var(--text-sub,#a0a0a5);cursor:pointer;">
            <input type="checkbox" name="remember_me" value="1" <?= $rememberMe ? 'checked' : '' ?> style="width:auto;margin:0;cursor:pointer;">
            <span>Save my contact info in browser cookies on send</span>
        </label>
        <button class="button" type="submit">Send message →</button>
    </form>
</section>
<?php require __DIR__.'/templates/footer.php'; ?>
