<?php

declare(strict_types=1);

$databaseDirectory = dirname(__DIR__) . '/database';
if (!is_dir($databaseDirectory) && !mkdir($databaseDirectory, 0775, true) && !is_dir($databaseDirectory)) {
    throw new RuntimeException('Mape za podatkovno zbirko ni mogoče ustvariti.');
}

$databasePath = $databaseDirectory . '/seznamko.sqlite';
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
