<?php

function query(PDO $pdo, string $sql, array $parameters = []): PDOStatement
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameters);
    return $stmt;
}

function totalJokes(PDO $pdo): int
{
    $stmt = query($pdo, 'SELECT COUNT(*) FROM joke');
    return (int) $stmt->fetchColumn();
}

function allJokes(PDO $pdo): array
{
    $sql = 'SELECT joke.id, joke.joketext, joke.jokedate, joke.authorid,
                   author.`name`, author.email, category.categoryName
            FROM joke
            INNER JOIN author ON joke.authorid = author.id
            INNER JOIN category ON joke.categoryid = category.id
            ORDER BY joke.jokedate DESC';
    return query($pdo, $sql)->fetchAll(PDO::FETCH_ASSOC);
}

function getJoke(PDO $pdo, int $id)
{
    $stmt = query($pdo, 'SELECT id, joketext, jokedate, authorid, categoryid FROM joke WHERE id = :id', [
        ':id' => $id,
    ]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function insertJoke(PDO $pdo, string $joketext, int $authorid, int $categoryid): void
{
    $sql = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid)
            VALUES (:joketext, CURDATE(), :authorid, :categoryid)';
    query($pdo, $sql, [
        ':joketext' => $joketext,
        ':authorid' => $authorid,
        ':categoryid' => $categoryid,
    ]);
}

function updateJoke(PDO $pdo, int $id, string $joketext): void
{
    $sql = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
    query($pdo, $sql, [
        ':joketext' => $joketext,
        ':id' => $id,
    ]);
}

function deleteJoke(PDO $pdo, int $id): void
{
    query($pdo, 'DELETE FROM joke WHERE id = :id', [':id' => $id]);
}

function allAuthors(PDO $pdo): array
{
    return query($pdo, 'SELECT id, name, email FROM author ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
}

function allAuthorsWithCount(PDO $pdo): array
{
    $sql = 'SELECT author.id, author.name, author.email, COUNT(joke.id) AS joke_count
            FROM author
            LEFT JOIN joke ON joke.authorid = author.id
            GROUP BY author.id, author.name, author.email
            ORDER BY author.name';
    return query($pdo, $sql)->fetchAll(PDO::FETCH_ASSOC);
}

function insertAuthor(PDO $pdo, string $name, string $email): void
{
    query($pdo, 'INSERT INTO author (name, email) VALUES (:name, :email)', [
        ':name' => $name,
        ':email' => $email,
    ]);
}

function deleteAuthor(PDO $pdo, int $id): void
{
    query($pdo, 'DELETE FROM author WHERE id = :id', [':id' => $id]);
}

function allCategories(PDO $pdo): array
{
    return query($pdo, 'SELECT id, categoryName FROM category ORDER BY categoryName')->fetchAll(PDO::FETCH_ASSOC);
}
