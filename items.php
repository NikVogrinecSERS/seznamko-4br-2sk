<?php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$userId = require_login();
$listId = filter_input(INPUT_GET, 'list_id', FILTER_VALIDATE_INT);
if (!$listId) {
    http_response_code(404);
    exit('Seznam ni bil najden. <a href="groups.php">Nazaj na skupine</a>');
}

$statement = $pdo->prepare('SELECT l.id_seznama, l.ime, l.opis, l.skupina_id, s.ime AS ime_skupine FROM SEZNAM l JOIN SKUPINA s ON s.id_skupine = l.skupina_id JOIN CLANSTVO c ON c.skupina_id = s.id_skupine WHERE l.id_seznama = :list_id AND c.uporabnik_id = :user_id');
$statement->execute(['list_id' => $listId, 'user_id' => $userId]);
$list = $statement->fetch();
if (!$list) {
    http_response_code(404);
    exit('Seznam ni bil najden. <a href="groups.php">Nazaj na skupine</a>');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? 'add');
    if ($action === 'toggle') {
        $itemId = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
        if ($itemId) {
            $update = $pdo->prepare('UPDATE ELEMENT SET opravljen = CASE WHEN opravljen = 1 THEN 0 ELSE 1 END WHERE id_elementa = :item_id AND seznam_id = :list_id');
            $update->execute(['item_id' => $itemId, 'list_id' => $listId]);
        }
        redirect('items.php?list_id=' . $listId);
    }
    if ($action === 'delete') {
        $itemId = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
        if ($itemId) {
            $delete = $pdo->prepare('DELETE FROM ELEMENT WHERE id_elementa = :item_id AND seznam_id = :list_id');
            $delete->execute(['item_id' => $itemId, 'list_id' => $listId]);
        }
        redirect('items.php?list_id=' . $listId);
    }

    $name = trim((string) ($_POST['naziv'] ?? ''));
    $description = trim((string) ($_POST['opis'] ?? ''));
    if ($name === '') {
        $error = 'Vnesite ime opravila.';
    } else {
        $insert = $pdo->prepare('INSERT INTO ELEMENT (naziv, opis, datum_dodajanja, seznam_id) VALUES (:naziv, :opis, :datum, :list_id)');
        $insert->execute(['naziv' => $name, 'opis' => $description ?: null, 'datum' => date('Y-m-d'), 'list_id' => $listId]);
        redirect('items.php?list_id=' . $listId);
    }
}

$itemsStatement = $pdo->prepare('SELECT id_elementa, naziv, opis, opravljen FROM ELEMENT WHERE seznam_id = :list_id ORDER BY opravljen ASC, id_elementa DESC');
$itemsStatement->execute(['list_id' => $listId]);
$items = $itemsStatement->fetchAll();
$completed = count(array_filter($items, static fn (array $item): bool => (int) $item['opravljen'] === 1));
$pageTitle = $list['ime'];
require __DIR__ . '/includes/header.php';
?>
<a class="back-link" href="lists.php?group_id=<?= (int) $list['skupina_id'] ?>">← <?= e($list['ime_skupine']) ?></a>
<div class="page-heading compact-heading">
    <p class="eyebrow">Seznam · <?= count($items) ?> <?= count($items) === 1 ? 'opravilo' : 'opravil' ?></p>
    <h1><?= e($list['ime']) ?><span class="heading-dot">.</span></h1>
    <p class="muted"><?= e($list['opis'] ?: 'Označite opravljeno in dodajajte nove stvari.') ?></p>
</div>
<?php if ($items): ?>
    <div class="completion-summary"><span><?= $completed ?> / <?= count($items) ?> opravljeno</span><span class="progress-track"><span style="width: <?= (int) round($completed / count($items) * 100) ?>%"></span></span></div>
    <div class="item-list">
        <?php foreach ($items as $item): ?>
            <div class="item-row <?= (int) $item['opravljen'] ? 'is-done' : '' ?>">
                <form method="post" class="toggle-form">
                    <input type="hidden" name="action" value="toggle"><input type="hidden" name="item_id" value="<?= (int) $item['id_elementa'] ?>">
                    <button class="check-button" type="submit" aria-label="<?= (int) $item['opravljen'] ? 'Označi kot nedokončano' : 'Označi kot opravljeno' ?>" aria-pressed="<?= (int) $item['opravljen'] ? 'true' : 'false' ?>"><?= (int) $item['opravljen'] ? '✓' : '' ?></button>
                </form>
                <div class="item-copy"><strong><?= e($item['naziv']) ?></strong><?php if ($item['opis']): ?><small><?= e($item['opis']) ?></small><?php endif; ?></div>
                <form method="post" class="delete-form" onsubmit="return confirm('Želite izbrisati to opravilo?')">
                    <input type="hidden" name="action" value="delete"><input type="hidden" name="item_id" value="<?= (int) $item['id_elementa'] ?>">
                    <button class="delete-button" type="submit" aria-label="Izbriši <?= e($item['naziv']) ?>">×</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state small-empty"><span class="empty-icon" aria-hidden="true">✓</span><h2>Prazen seznam</h2><p>Dodajte opravilo, da začnete.</p></div>
<?php endif; ?>
<div class="section-heading create-heading"><h2>Dodaj opravilo</h2></div>
<form class="card form-card create-form" method="post">
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <label for="naziv">Kaj je treba narediti?</label>
    <input id="naziv" name="naziv" maxlength="255" placeholder="npr. Kupiti mleko" required>
    <label for="opis">Podrobnosti <span class="label-note">(neobvezno)</span></label>
    <input id="opis" name="opis" placeholder="Količina, opomba ...">
    <button class="button primary full" type="submit">Dodaj na seznam <span aria-hidden="true">＋</span></button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
