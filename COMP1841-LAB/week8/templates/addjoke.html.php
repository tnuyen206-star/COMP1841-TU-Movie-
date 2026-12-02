<h2>Add a new joke</h2>
<p>Fill in the form below to add your own joke:</p>

<form action="addjoke.php" method="post">
    <label for="joketext">Type your joke here:</label>
    <textarea id="joketext" name="joketext" rows="4" cols="40" required></textarea>

    <label for="authorid">Who wrote this joke?</label>
    <select id="authorid" name="authorid" required>
        <?php foreach ($authors as $author): ?>
            <option value="<?= (int) $author['id'] ?>">
                <?= htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="categoryid">Pick a joke category:</label>
    <select id="categoryid" name="categoryid" required>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int) $category['id'] ?>">
                <?= htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" value="Add joke">
</form>
