<h2>Edit joke</h2>

<form action="editjoke.php" method="post">
    <input type="hidden" name="id" value="<?= (int) $joke['id'] ?>">

    <label for="joketext">Type your joke here:</label>
    <textarea id="joketext" name="joketext" rows="4" cols="40" required><?= htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8') ?></textarea>

    <input type="submit" value="Save changes">
</form>
