<h2>Jokes List (Admin)</h2>
<p>Here are all the jokes from database <strong>COMP1841</strong>.</p>
<p>Total jokes: <strong><?= (int) $totalJokes ?></strong></p>

<?php if (empty($jokes)): ?>
    <p>No jokes found in the database.</p>
<?php else: ?>
    <?php foreach ($jokes as $joke): ?>
        <blockquote>
            <p>
                <?= htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8') ?>
                <br>
                <small>Category: <?= htmlspecialchars($joke['categoryName'], ENT_QUOTES, 'UTF-8') ?></small>
                <br>
                <small><em>(<?= htmlspecialchars(date('l, j F Y', strtotime($joke['jokedate'])), ENT_QUOTES, 'UTF-8') ?>)</em></small>
                <br>
                <small>
                    (by <a href="mailto:<?= htmlspecialchars($joke['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($joke['name'], ENT_QUOTES, 'UTF-8') ?></a>
                    | <a href="editjoke.php?id=<?= (int) $joke['id'] ?>">Edit</a>)
                </small>
            </p>
            <form action="deletejoke.php" method="post">
                <input type="hidden" name="id" value="<?= (int) $joke['id'] ?>">
                <input type="submit" value="Delete" class="delete-btn">
            </form>
        </blockquote>
    <?php endforeach; ?>
<?php endif; ?>
