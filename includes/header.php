<?php

require_once __DIR__ . '/auth.php';
$pageTitle = $pageTitle ?? 'Seznamko';
?><!doctype html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f3ed">
    <title><?= e($pageTitle) ?> · Seznamko</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="screen-frame">
    <main class="app-shell">
        <header class="topbar">
            <a class="brand" href="<?= current_user_id() ? 'groups.php' : 'index.php' ?>" aria-label="Seznamko – domov">
                <span class="brand-mark" aria-hidden="true">S</span><span>seznamko</span>
            </a>
            <?php if (current_user_id()): ?><a class="topbar-link" href="logout.php">Odjava</a><?php endif; ?>
        </header>
        <section class="page-content">
