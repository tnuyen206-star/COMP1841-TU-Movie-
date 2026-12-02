<h2>Register</h2>
<p>Create a new account to join the Internet Joke Database.</p>

<form action="register_query.php" method="post">
    <label for="firstname">Firstname:</label>
    <input type="text" id="firstname" name="firstname" required autofocus>

    <label for="lastname">Lastname:</label>
    <input type="text" id="lastname" name="lastname" required>

    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required autocomplete="username">

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required autocomplete="new-password">

    <input type="submit" name="register" value="Register">

    <p style="clear: both; padding-top: 1em;">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</form>
