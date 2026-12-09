<?php

require __DIR__ . '/../bootstrap.php';

if (isset($_SESSION['user_id'])) {
    header('Location: tableau-de-bord.php');
    exit();
}

$email = '';
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $motDePasse === '') {
        $erreur = $traductions[$langue]['login.erreur_champs'];
    } else {
        $user = $utilisateursManager->verifierIdentifiants($email, $motDePasse);

        if ($user) {
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['prenom'] = $user->getPrenom();
            $_SESSION['nom'] = $user->getNom();
            $_SESSION['role'] = $user->getIdRole();

            setcookie(LANGUE_COOKIE_NOM, $user->getLangue(), time() + LANGUE_COOKIE_DUREE, '/');

            header('Location: tableau-de-bord.php');
            exit();
        }

        $erreur = $traductions[$langue]['login.erreur_identifiants'];
    }
}

$pageTitle = $traductions[$langue]['login.titre'];
require __DIR__ . '/../templates/header.php';
?>

<main class="auth">
    <div class="auth__court">
        <form class="auth__card" method="post" action="login.php">
            <h1><?= htmlspecialchars($traductions[$langue]['login.titre']) ?></h1>

            <?php if ($erreur) { ?>
                <p class="alert alert--error"><?= htmlspecialchars($erreur) ?></p>
            <?php } ?>

            <label class="field">
                <span><?= htmlspecialchars($traductions[$langue]['champ.email']) ?></span>
                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required autocomplete="email">
            </label>

            <label class="field">
                <span><?= htmlspecialchars($traductions[$langue]['champ.mot_de_passe']) ?></span>
                <input type="password" name="mot_de_passe" required autocomplete="current-password">
            </label>

            <button class="btn btn--green btn--block" type="submit"><?= htmlspecialchars($traductions[$langue]['login.bouton']) ?></button>

            <p class="auth__switch"><?= htmlspecialchars($traductions[$langue]['login.pas_de_compte']) ?> <a href="register.php"><?= htmlspecialchars($traductions[$langue]['header.s_inscrire']) ?></a></p>
        </form>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
