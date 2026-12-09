<?php

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

$profil = $utilisateursManager->getUtilisateurParId($userId);
$emailActuel = $profil->getEmail();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profil->setPrenom($_POST['prenom'] ?? '');
    $profil->setNom($_POST['nom'] ?? '');
    $profil->setEmail($_POST['email'] ?? '');
    $profil->setLangue($_POST['langue_preferee'] ?? '');

    $erreurs = $profil->valider();

    if (!$erreurs && $utilisateursManager->emailExiste($profil->getEmail(), $profil->getId())) {
        $erreurs[] = 'register.erreur_email_existe';
    }

    $ancienMotDePasse = $_POST['ancien_mot_de_passe'] ?? '';
    $nouveauMotDePasse = $_POST['nouveau_mot_de_passe'] ?? '';
    $confirmationMotDePasse = $_POST['confirmation_mot_de_passe'] ?? '';
    $changerMotDePasse = $nouveauMotDePasse !== '' || $confirmationMotDePasse !== '';

    if ($changerMotDePasse) {
        if (!$utilisateursManager->verifierIdentifiants($emailActuel, $ancienMotDePasse)) {
            $erreurs[] = 'erreur.ancien_mot_de_passe';
        }
        $erreurs = array_merge($erreurs, Utilisateur::validerMotDePasse($nouveauMotDePasse));
        if ($nouveauMotDePasse !== $confirmationMotDePasse) {
            $erreurs[] = 'erreur.confirmation_mot_de_passe';
        }
    }

    if (!$erreurs) {
        $utilisateursManager->modifierUtilisateur($profil);
        if ($changerMotDePasse) {
            $utilisateursManager->modifierMotDePasse($profil->getId(), $nouveauMotDePasse);
        }

        $_SESSION['prenom'] = $profil->getPrenom();
        $_SESSION['nom'] = $profil->getNom();
        $_SESSION['message_succes'] = 'profil.enregistre';

        setcookie(LANGUE_COOKIE_NOM, $profil->getLangue(), time() + LANGUE_COOKIE_DUREE, '/');

        header('Location: profil.php');
        exit();
    }
}

$messageSucces = $_SESSION['message_succes'] ?? null;
unset($_SESSION['message_succes']);

$pageTitle = $traductions[$langue]['profil.titre'];
$menuActif = 'profil';
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container">
        <h1><?= htmlspecialchars($traductions[$langue]['profil.titre']) ?></h1>

        <?php if ($messageSucces) { ?>
            <p class="alert alert--success"><?= htmlspecialchars($traductions[$langue][$messageSucces]) ?></p>
        <?php } ?>

        <div class="profile-grid">
            <section class="panel profile-card">
                <img src="assets/img/avatar.svg" alt="">
                <p class="profile-card__name"><?= htmlspecialchars($_SESSION['prenom']) ?> <?= htmlspecialchars($_SESSION['nom']) ?></p>
                <p class="profile-card__email"><?= htmlspecialchars($emailActuel) ?></p>
                <p><span class="chip"><?= htmlspecialchars($traductions[$langue]['role.' . $_SESSION['role']]) ?></span></p>
                <a class="btn btn--outline btn--small" href="logout.php"><?= htmlspecialchars($traductions[$langue]['header.se_deconnecter']) ?></a>
            </section>

            <form class="form-card" method="post" action="profil.php">
                <?php if ($erreurs) { ?>
                    <div class="alert alert--error">
                        <ul>
                            <?php foreach ($erreurs as $erreur) { ?>
                                <li><?= htmlspecialchars($traductions[$langue][$erreur]) ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <h2><?= htmlspecialchars($traductions[$langue]['profil.informations']) ?></h2>

                <div class="field-row">
                    <label class="field">
                        <span><?= htmlspecialchars($traductions[$langue]['champ.prenom']) ?></span>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($profil->getPrenom()) ?>" required maxlength="100">
                    </label>
                    <label class="field">
                        <span><?= htmlspecialchars($traductions[$langue]['champ.nom']) ?></span>
                        <input type="text" name="nom" value="<?= htmlspecialchars($profil->getNom()) ?>" required maxlength="100">
                    </label>
                </div>

                <div class="field-row">
                    <label class="field">
                        <span><?= htmlspecialchars($traductions[$langue]['champ.email']) ?></span>
                        <input type="email" name="email" value="<?= htmlspecialchars($profil->getEmail()) ?>" required maxlength="255">
                    </label>
                    <label class="field">
                        <span><?= htmlspecialchars($traductions[$langue]['champ.langue_preferee']) ?></span>
                        <select name="langue_preferee">
                            <?php foreach (Utilisateur::LANGUES as $codeLangue) { ?>
                                <option value="<?= $codeLangue ?>" <?= $profil->getLangue() === $codeLangue ? 'selected' : '' ?>><?= htmlspecialchars($traductions[$langue]['langue.' . $codeLangue]) ?></option>
                            <?php } ?>
                        </select>
                    </label>
                </div>

                <hr class="separator">

                <h2><?= htmlspecialchars($traductions[$langue]['profil.mot_de_passe']) ?></h2>
                <p class="hint"><?= htmlspecialchars($traductions[$langue]['profil.mot_de_passe_aide']) ?></p>

                <label class="field">
                    <span><?= htmlspecialchars($traductions[$langue]['champ.ancien_mot_de_passe']) ?></span>
                    <input type="password" name="ancien_mot_de_passe" autocomplete="current-password">
                </label>

                <div class="field-row">
                    <label class="field">
                        <span><?= htmlspecialchars($traductions[$langue]['champ.nouveau_mot_de_passe']) ?> <small><?= htmlspecialchars($traductions[$langue]['champ.mot_de_passe_aide']) ?></small></span>
                        <input type="password" name="nouveau_mot_de_passe" minlength="<?= Utilisateur::MOT_DE_PASSE_LONGUEUR_MIN ?>" autocomplete="new-password">
                    </label>
                    <label class="field">
                        <span><?= htmlspecialchars($traductions[$langue]['champ.confirmation_mot_de_passe']) ?></span>
                        <input type="password" name="confirmation_mot_de_passe" autocomplete="new-password">
                    </label>
                </div>

                <div class="form-actions">
                    <a class="btn btn--outline btn--small" href="profil.php"><?= htmlspecialchars($traductions[$langue]['action.annuler']) ?></a>
                    <button class="btn btn--green btn--small" type="submit"><?= htmlspecialchars($traductions[$langue]['action.enregistrer']) ?></button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
