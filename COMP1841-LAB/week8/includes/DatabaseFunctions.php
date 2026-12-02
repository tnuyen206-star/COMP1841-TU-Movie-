<?php

function totalJokes(PDO $pdo): int
{
    $result = $pdo->query('SELECT COUNT(*) FROM joke');

    return (int) $result->fetchColumn();
}
