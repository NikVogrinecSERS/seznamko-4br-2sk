<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $location): never
{
    header('Location: ' . $location);
    exit;
}

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function require_login(): int
{
    $userId = current_user_id();
    if ($userId === null) {
        redirect('login.php');
    }

    return $userId;
}

function user_is_member(PDO $pdo, int $userId, int $groupId): bool
{
    $statement = $pdo->prepare('SELECT 1 FROM CLANSTVO WHERE uporabnik_id = :user_id AND skupina_id = :group_id');
    $statement->execute(['user_id' => $userId, 'group_id' => $groupId]);

    return (bool) $statement->fetchColumn();
}
