<?php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$userId = require_login();
$groupId = filter_input(INPUT_GET, 'group_id', FILTER_VALIDATE_INT);
if (!$groupId || !user_is_member($pdo, $userId, $groupId)) {
    http_response_code(404);
    exit('Skupina ni bila najdena. <a href="groups.php">Nazaj na skupine</a>');
}

$groupStatement = $pdo->prepare('SELECT ime, opis FROM SKUPINA WHERE id_skupine = :id');
$groupStatement->execute(['id' => $groupId]);
$group = $groupStatement->fetch();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['ime'] ?? ''));
    $description = trim((string) ($_POST['opis'] ?? ''));
    if ($name === '') {
        $error = 'Vnesite ime seznama.';
    } else {
        $statement = $pdo->prepare('INSERT INTO SEZNAM (ime, opis, datum_ustvarjanja, skupina_id) VALUES (:ime, :opis, :datum, :group_id)');
        $statement->execute(['ime' => $name, 'opis' => $description ?: null, 'datum' => date('Y-m-d'), 'group_id' => $groupId]);
        redirect('items.php?list_id=' . (int) $pdo->lastInsertId());
    }
}

$statement = $pdo->prepare('SELECT l.id_seznama, l.ime, l.opis, COUNT(e.id_elementa) AS skupaj, SUM(CASE WHEN e.opravljen = 1 THEN 1 ELSE 0 END) AS opravljeno FROM SEZNAM l LEFT JOIN ELEMENT e ON e.seznam_id = l.id_seznama WHERE l.skupina_id = :group_id GROUP BY l.id_seznama ORDER BY l.datum_ustvarjanja DESC, l.id_seznama DESC');
$statement->execute(['group_id' => $groupId]);
$lists = $statement->fetchAll();
$pageTitle = $group['ime'];
require __DIR__ . '/includes/header.php';
?>
<a class="back-link" href="groups.php">← Vse skupine</a>
<div class="page-heading compact-heading">
    <p class="eyebrow">Skupina</p>
    <h1><?= e($group['ime']) ?><span class="heading-dot">.</span></h1>
    <p class="muted"><?= e($group['opis'] ?: 'Skupni seznami in opravila.') ?></p>
</div>
<div class="section-heading"><h2>Seznami</h2><span class="count-pill"><?= count($lists) ?></span></div>
<?php if ($lists): ?>
    <div class="card-list">
        <?php foreach ($lists as $list): $total = (int) $list['skupaj']; $done = (int) $list['opravljeno']; $progress = $total ? (int) round($done / $total * 100) : 0; ?>
            <a class="list-card" href="items.php?list_id=<?= (int) $list['id_seznama'] ?>">
                <span class="list-icon" aria-hidden="true">☷</span>
                <span class="card-copy"><strong><?= e($list['ime']) ?></strong><small><?= e($list['opis'] ?: ($total ? "$done od $total opravljeno" : 'Za zdaj je še prazen')) ?></small><span class="progress-track"><span style="width: <?= $progress ?>%"></span></span></span>
                <span class="card-arrow" aria-hidden="true">›</span>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state small-empty"><span class="empty-icon" aria-hidden="true">☷</span><h2>Še ni seznamov</h2><p>Dodajte prvi seznam spodaj.</p></div>
<?php endif; ?>
<div class="section-heading create-heading"><h2>Ustvari seznam</h2></div>
<form class="card form-card create-form" method="post">
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <label for="ime">Ime seznama</label>
    <input id="ime" name="ime" maxlength="100" placeholder="npr. Tedenski nakup" required>
    <label for="opis">Opis <span class="label-note">(neobvezno)</span></label>
    <input id="opis" name="opis" maxlength="500" placeholder="Kratek opis">
    <button class="button primary full" type="submit">Ustvari seznam <span aria-hidden="true">＋</span></button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
