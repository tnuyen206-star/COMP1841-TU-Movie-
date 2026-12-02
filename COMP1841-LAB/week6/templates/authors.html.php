<h2>Authors</h2>
<p>Each joke belongs to one author. Deleting an author also deletes their jokes (foreign key with <strong>ON DELETE CASCADE</strong>).</p>

<?php if (empty($authors)): ?>
    <p>No authors found in the database.</p>
<?php else: ?>
    <table class="author-table">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Jokes</th>
            <th></th>
        </tr>
        <?php foreach ($authors as $author): ?>
            <tr>
                <td><?= htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><a href="mailto:<?= htmlspecialchars($author['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($author['email'], ENT_QUOTES, 'UTF-8') ?></a></td>
                <td><?= (int) $author['joke_count'] ?></td>
                <td>
                    <form action="authors.php" method="post">
                        <input type="hidden" name="delete_id" value="<?= (int) $author['id'] ?>">
                        <input type="submit" value="Delete" class="delete-btn">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<h2>Add a new author</h2>
<form action="authors.php" method="post">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <input type="submit" value="Add author">
</form>
