<h2>Login</h2>
<p>Please enter your credentials to log in.</p>

<form action="login_query.php" method="post">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required autocomplete="username" autofocus>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required autocomplete="current-password">

    <input type="submit" name="login" value="Login">

    <p style="clear: both; padding-top: 1em;">
        Don't have an account? <a href="registration.php">Register here</a>
    </p>
</form>
