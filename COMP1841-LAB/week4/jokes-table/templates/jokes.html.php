<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') : 'Jokes'; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { border: 1px solid #999; padding: 10px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; }
        td img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
        .date { white-space: nowrap; }
    </style>
</head>
<body>
    <h1>Jokes with dates and images</h1>

    <?php if (isset($output)): ?>
        <p><?php echo htmlspecialchars($output, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Joke</th>
                <th>Date</th>
                <th>Image</th>
            </tr>
            <?php foreach ($jokes as $joke): ?>
            <tr>
                <td><?php echo htmlspecialchars($joke['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="date">
                    <?php
                    // Configure / format the MySQL DATE for display
                    // Original format from DB: YYYY-MM-DD
                    // Display as e.g. Monday, 1 September 2025
                    $date = date('l, j F Y', strtotime($joke['jokedate']));
                    echo htmlspecialchars($date, ENT_QUOTES, 'UTF-8');
                    ?>
                    <br>
                    <small>(<?php echo htmlspecialchars(date('d/m/Y', strtotime($joke['jokedate'])), ENT_QUOTES, 'UTF-8'); ?>)</small>
                </td>
                <td>
                    <?php if (!empty($joke['image'])): ?>
                        <img src="images/<?php echo htmlspecialchars($joke['image'], ENT_QUOTES, 'UTF-8'); ?>"
                             alt="Joke image">
                    <?php else: ?>
                        No image
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <p><a href="../jokes/">Back to simple joke list</a></p>
</body>
</html>
