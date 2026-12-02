<?php
require_once __DIR__.'/includes/functions.php';
$pageTitle='Register | TU';
$errors=[];
$username=$email=$password=$confirm='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $username=trim($_POST['username']??'');
    $email=trim($_POST['email']??'');
    $password=$_POST['password']??'';
    $confirm=$_POST['confirm']??'';
    if(strlen($username)<3)$errors[]='Username needs at least 3 characters.';
    if(strlen($username)>50)$errors[]='Username cannot exceed 50 characters.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190)$errors[]='Please enter a valid email address.';
    if(strlen($password)<6)$errors[]='Password needs at least 6 characters.';
    if($password !== $confirm)$errors[]='Passwords do not match.';
    if(!$errors){
        $check=db()->prepare('SELECT id FROM users WHERE username = ?');
        $check->execute([$username]);
        if($check->fetch())$errors[]='That username is already taken.';
        $check2=db()->prepare('SELECT id FROM users WHERE email = ?');
        $check2->execute([$email]);
        if($check2->fetch())$errors[]='That email is already registered.';
    }
    if(!$errors){
        db()->prepare('INSERT INTO users (username, password_hash, email, role) VALUES (?,?,?,?)')->execute([$username, password_hash($password, PASSWORD_DEFAULT), $email, 'member']);
        flash('notice','Account created. Welcome to TU Movie!');
        redirect('index.php');
    }
}
require __DIR__.'/templates/header.php';
?>
<section class="form-wrap">
    <span class="eyebrow">TU Movie community</span>
    <h1>Create member account</h1>
    <p class="meta">Members can post reviews; every review goes to the admit for approval before it is published.</p>
    <?php foreach($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>
    <form method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <label for="username">Username</label>
        <input id="username" name="username" required minlength="3" maxlength="50" value="<?= e($username) ?>" autocomplete="username">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="190" value="<?= e($email) ?>" autocomplete="email">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required minlength="6" value="<?= e($password) ?>" autocomplete="new-password">
        <label for="confirm">Confirm password</label>
        <input id="confirm" name="confirm" type="password" required value="<?= e($confirm) ?>" autocomplete="new-password">
        <button class="button" type="submit">Register →</button>
    </form>
    <p class="meta" style="margin-top:22px">Already have an account? <a href="<?= url('login.php') ?>">Log in →</a></p>
</section>
<?php require __DIR__.'/templates/footer.php'; ?>
