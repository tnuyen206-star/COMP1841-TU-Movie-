<h2>Internet Joke Database</h2>
<p>Welcome to the Internet Joke Database</p>
<?php if (isset($_SESSION['user'])): ?>
    <p>You are logged in as <strong><?= htmlspecialchars($_SESSION['name'] ?? $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></strong> (<em><?= htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8') ?></em>).</p>
<?php endif; ?>
