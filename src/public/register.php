<?php

require __DIR__ . '/../bootstrap.php';

if ($utilisateur) {
    header('Location: index.php');
    exit;
}

$donnees = [
    'prenom' => '',
    'nom' => '',
    'email' => '',
    'sexe' => '',
    'date_naissance' => '',
];
$donnees['langue'] = $langue;
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['prenom', 'nom', 'email', 'sexe', 'date_naissance'] as $champ) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $nouvelUtilisateur = new Utilisateur($donnees);
    $erreurs = $nouvelUtilisateur->valider($motDePasse);

    if (!$erreurs && $utilisateursManager->emailExiste($nouvelUtilisateur->getEmail())) {
        $erreurs[] = 'register.erreur_email_existe';
    }

    if (!$erreurs) {
        $id = $utilisateursManager->ajouterUtilisateur($nouvelUtilisateur, $motDePasse);

        connecter($utilisateursManager->getUtilisateurParId($id));
        header('Location: index.php');
        exit;
    }
}

$pageTitle = $traductions[$langue]['register.titre'];
require __DIR__ . '/../templates/header.php';
?>

<main class="auth">
    <div class="auth__court auth__court--ball-left">
        <form class="auth__card" method="post" action="register.php">
            <h1><?= htmlspecialchars($traductions[$langue]['register.titre']) ?></h1>

            <?php if ($erreurs) { ?>
                <div class="alert alert--error">
                    <ul>
                        <?php foreach ($erreurs as $erreur) { ?>
                            <li><?= htmlspecialchars($traductions[$langue][$erreur]) ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <div class="field-row">
                <label class="field">
                    <span><?= htmlspecialchars($traductions[$langue]['champ.prenom']) ?></span>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($donnees['prenom']) ?>" required maxlength="100" autocomplete="given-name">
                </label>
                <label class="field">
                    <span><?= htmlspecialchars($traductions[$langue]['champ.nom']) ?></span>
                    <input type="text" name="nom" value="<?= htmlspecialchars($donnees['nom']) ?>" required maxlength="100" autocomplete="family-name">
                </label>
            </div>

            <label class="field">
                <span><?= htmlspecialchars($traductions[$langue]['champ.email']) ?></span>
                <input type="email" name="email" value="<?= htmlspecialchars($donnees['email']) ?>" required maxlength="255" autocomplete="email">
            </label>

            <label class="field">
                <span><?= htmlspecialchars($traductions[$langue]['champ.mot_de_passe']) ?> <small><?= htmlspecialchars($traductions[$langue]['champ.mot_de_passe_aide']) ?></small></span>
                <input type="password" name="mot_de_passe" required minlength="<?= Utilisateur::MOT_DE_PASSE_LONGUEUR_MIN ?>" autocomplete="new-password">
            </label>

            <div class="field-row">
                <label class="field">
                    <span><?= htmlspecialchars($traductions[$langue]['champ.sexe']) ?></span>
                    <select name="sexe">
                        <option value="">—</option>
                        <?php foreach (Utilisateur::SEXES as $sexe) { ?>
                            <option value="<?= htmlspecialchars($sexe) ?>" <?= $donnees['sexe'] === $sexe ? 'selected' : '' ?>>
                                <?= htmlspecialchars($traductions[$langue]['sexe.' . $sexe]) ?>
                            </option>
                        <?php } ?>
                    </select>
                </label>
                <label class="field">
                    <span><?= htmlspecialchars($traductions[$langue]['champ.date_naissance']) ?></span>
                    <input type="date" name="date_naissance" value="<?= htmlspecialchars($donnees['date_naissance']) ?>" max="<?= date('Y-m-d') ?>">
                </label>
            </div>

            <button class="btn btn--green btn--block" type="submit"><?= htmlspecialchars($traductions[$langue]['register.bouton']) ?></button>

            <p class="auth__switch"><?= htmlspecialchars($traductions[$langue]['register.deja_compte']) ?> <a href="login.php"><?= htmlspecialchars($traductions[$langue]['header.se_connecter']) ?></a></p>
        </form>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
