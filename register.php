<?php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (current_user_id() !== null) {
    redirect('groups.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['ime'] ?? ''));
    $surname = trim((string) ($_POST['priimek'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($name === '' || $surname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Izpolnite vsa polja in vnesite veljaven e-poštni naslov.';
    } elseif (strlen($password) < 8) {
        $error = 'Geslo naj vsebuje vsaj 8 znakov.';
    } else {
        try {
            $statement = $pdo->prepare('INSERT INTO UPORABNIK (ime, priimek, email, geslo, datum_registracije) VALUES (:ime, :priimek, :email, :geslo, :datum)');
            $statement->execute([
                'ime' => $name,
                'priimek' => $surname,
                'email' => $email,
                'geslo' => password_hash($password, PASSWORD_DEFAULT),
                'datum' => date('Y-m-d'),
            ]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            redirect('groups.php');
        } catch (PDOException $exception) {
            if (str_contains($exception->getMessage(), 'UNIQUE')) {
                $error = 'Račun s tem e-poštnim naslovom že obstaja.';
            } else {
                throw $exception;
            }
        }
    }
}

$pageTitle = 'Registracija';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-intro compact-intro">
    <p class="eyebrow">Začnimo skupaj</p>
    <h1>Ustvarite račun.</h1>
    <p class="muted">V nekaj trenutkih boste pripravljeni na prvi seznam.</p>
</div>
<form class="card form-card" method="post">
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <label for="ime">Ime</label>
    <input id="ime" name="ime" autocomplete="given-name" required value="<?= e($_POST['ime'] ?? '') ?>">
    <label for="priimek">Priimek</label>
    <input id="priimek" name="priimek" autocomplete="family-name" required value="<?= e($_POST['priimek'] ?? '') ?>">
    <label for="email">E-poštni naslov</label>
    <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>">
    <label for="password">Geslo <span class="label-note">(vsaj 8 znakov)</span></label>
    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
    <button class="button primary full" type="submit">Ustvari račun <span aria-hidden="true">→</span></button>
    <p class="form-hint">Že imate račun? <a href="login.php">Prijavite se</a>.</p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
