<?php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$userId = require_login();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['ime'] ?? ''));
    $description = trim((string) ($_POST['opis'] ?? ''));
    if ($name === '') {
        $error = 'Vnesite ime skupine.';
    } else {
        $pdo->beginTransaction();
        $statement = $pdo->prepare('INSERT INTO SKUPINA (ime, opis, datum_ustvarjanja, ustvaril_uporabnik_id) VALUES (:ime, :opis, :datum, :user_id)');
        $statement->execute(['ime' => $name, 'opis' => $description ?: null, 'datum' => date('Y-m-d'), 'user_id' => $userId]);
        $groupId = (int) $pdo->lastInsertId();
        $membership = $pdo->prepare('INSERT INTO CLANSTVO (uporabnik_id, skupina_id, vloga, datum_pridruzitve) VALUES (:user_id, :group_id, :role, :datum)');
        $membership->execute(['user_id' => $userId, 'group_id' => $groupId, 'role' => 'ustvarjalec', 'datum' => date('Y-m-d')]);
        $pdo->commit();
        redirect('lists.php?group_id=' . $groupId);
    }
}

$statement = $pdo->prepare('SELECT s.id_skupine, s.ime, s.opis, COUNT(DISTINCT l.id_seznama) AS stevilo_seznamov FROM SKUPINA s JOIN CLANSTVO c ON c.skupina_id = s.id_skupine LEFT JOIN SEZNAM l ON l.skupina_id = s.id_skupine WHERE c.uporabnik_id = :user_id GROUP BY s.id_skupine ORDER BY s.datum_ustvarjanja DESC, s.id_skupine DESC');
$statement->execute(['user_id' => $userId]);
$groups = $statement->fetchAll();
$pageTitle = 'Moje skupine';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <p class="eyebrow">Pozdravljeni, <?= e($_SESSION['user_name'] ?? 'član') ?></p>
    <h1>Moje skupine<span class="heading-dot">.</span></h1>
    <p class="muted">Organizirajte opravila, nakupe in načrte skupaj.</p>
</div>
<?php if ($groups): ?>
    <div class="section-heading"><h2>Vaše skupine</h2><span class="count-pill"><?= count($groups) ?></span></div>
    <div class="card-list">
        <?php foreach ($groups as $group): ?>
            <a class="group-card" href="lists.php?group_id=<?= (int) $group['id_skupine'] ?>">
                <span class="group-icon" aria-hidden="true">✳</span>
                <span class="card-copy"><strong><?= e($group['ime']) ?></strong><small><?= e($group['opis'] ?: 'Skupni prostor') ?></small></span>
                <span class="card-meta"><?= (int) $group['stevilo_seznamov'] ?> <span aria-hidden="true">›</span></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state"><span class="empty-icon" aria-hidden="true">☼</span><h2>Začnite s prvo skupino</h2><p>Ustvarite prostor za dom, prijatelje ali naslednji projekt.</p></div>
<?php endif; ?>
<div class="section-heading create-heading"><h2>Nova skupina</h2></div>
<form class="card form-card create-form" method="post">
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <label for="ime">Ime skupine</label>
    <input id="ime" name="ime" maxlength="100" placeholder="npr. Naš dom" required>
    <label for="opis">Kratek opis <span class="label-note">(neobvezno)</span></label>
    <input id="opis" name="opis" placeholder="Za kaj jo boste uporabljali?">
    <button class="button primary full" type="submit">Ustvari skupino <span aria-hidden="true">＋</span></button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
