</main>
<footer>
    <a class="brand brand-logo" href="<?= url() ?>">
        <img src="<?= url('assets/tu-logo.png') ?>" alt="TU Movie">
    </a>
    <p>Exceptional stories, one place to discover them.</p>
    <div>
        <a href="<?= url('movies.php') ?>">Discover</a>
        <a href="<?= url('contact.php') ?>">Contact</a>
        <a href="#cookies" class="trigger-cookie-banner">Cookie Settings</a>
        <a href="<?= url('admin/') ?>">Admin</a>
    </div>
    <small>© <?= date('Y') ?> TU Movie. COMP1841 Coursework.</small>
</footer>
<?php require __DIR__ . '/cookie-banner.php'; ?>
<script src="<?= url('assets/app.js?v=' . filemtime(__DIR__ . '/../assets/app.js')) ?>"></script>
</body>
</html>
