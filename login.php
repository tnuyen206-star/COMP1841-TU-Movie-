<?php
require_once __DIR__.'/includes/functions.php';
$pageTitle='Login | TU';
$errors=[];
$username=$password='';
$user=current_user();
if($user){
    flash('notice','You are already logged in.');
    redirect($user['role']==='admit'?'admin/reviews.php':'index.php');
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $username=trim($_POST['username']??'');
    $password=$_POST['password']??'';
    if(strlen($username)<3)$errors[]='Please enter a username.';
    if($password==='')$errors[]='Please enter your password.';
    if(!$errors){
        if($account=login_user($username,$password)){
            if(!empty($account['disabled'])){
                $errors[]='This account has been disabled by an administrator.';
            }else{
                if($account['role']==='admit'){
                    flash('notice','Welcome back, admit.');
                    redirect('admin/reviews.php');
                }
                flash('notice','Welcome back, member.');
                redirect('index.php');
            }
        }else{
            $errors[]='Invalid username or password.';
        }
    }
}
require __DIR__.'/templates/header.php';
?>
<section class="form-wrap">
    <span class="eyebrow">TU Movie accounts</span>
    <h1>Log in</h1>
    <p class="meta">Members share reviews with the community. Admits review every comment before it is published.</p>
    <?php foreach($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>
    <form method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <label for="username">Username or Email</label>
        <input id="username" name="username" required minlength="3" value="<?= e($username) ?>" autocomplete="username" autofocus>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required value="<?= e($password) ?>" autocomplete="current-password">
        <button class="button" type="submit">Log in →</button>
    </form>
    <p class="meta" style="margin-top:22px">New here? <a href="<?= url('register.php') ?>">Create a member account →</a></p>
</section>
<?php require __DIR__.'/templates/footer.php'; ?>
