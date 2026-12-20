<?php

declare(strict_types=1);

$databasePath = dirname(__DIR__) . '/seznamko.sqlite';
$isNewDatabase = !file_exists($databasePath) || filesize($databasePath) === 0;

$pdo = new PDO('sqlite:' . $databasePath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$pdo->exec('PRAGMA foreign_keys = ON');

if ($isNewDatabase) {
    $schema = file_get_contents(dirname(__DIR__) . '/baza.sql');
    if ($schema === false) {
        throw new RuntimeException('Datoteke s shemo baze ni mogoče prebrati.');
    }

    $pdo->exec($schema);
}