<?php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (current_user_id() !== null) {
    redirect('groups.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $statement = $pdo->prepare('SELECT id_uporabnika, ime, geslo FROM UPORABNIK WHERE email = :email');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if ($user && password_verify($password, $user['geslo'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id_uporabnika'];
        $_SESSION['user_name'] = $user['ime'];
        redirect('groups.php');
    }
    $error = 'E-poštni naslov ali geslo ni pravilno.';
}

$pageTitle = 'Prijava';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-intro">
    <p class="eyebrow">Dobrodošli nazaj</p>
    <h1>Vse pomembno<br>na enem mestu.</h1>
    <p class="muted">Prijavite se in nadaljujte s svojimi skupnimi seznami.</p>
</div>
<form class="card form-card" method="post">
    <?php if ($error !== ''): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <label for="email">E-poštni naslov</label>
    <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>">
    <label for="password">Geslo</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button class="button primary full" type="submit">Prijava <span aria-hidden="true">→</span></button>
    <p class="form-hint">Še nimate računa? <a href="register.php">Ustvarite ga</a>.</p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
