<?php

require __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['role'] !== Utilisateur::ROLE_ADMIN) {
    header('Location: 403.php');
    exit();
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUtilisateur = (int) ($_POST['id_utilisateur'] ?? 0);
    $idRole = (int) ($_POST['id_role'] ?? 0);

    if ($idUtilisateur === $_SESSION['user_id']) {
        $erreurs[] = 'admin.erreur_soi_meme';
    } elseif ($idRole !== Utilisateur::ROLE_JOUEUR && $idRole !== Utilisateur::ROLE_ADMIN) {
        $erreurs[] = 'admin.erreur_role';
    } elseif (!$utilisateursManager->getUtilisateurParId($idUtilisateur)) {
        $erreurs[] = 'admin.erreur_utilisateur';
    } else {
        $utilisateursManager->changerRole($idUtilisateur, $idRole);

        header('Location: admin.php');
        exit();
    }
}

$recherche = trim($_GET['recherche'] ?? '');
$utilisateurs = $recherche === '' ? $utilisateursManager->getUtilisateurs() : $utilisateursManager->rechercherUtilisateurs($recherche);
$matchsParUtilisateur = $matchsManager->compterMatchsParUtilisateur();

$pageTitle = $traductions[$langue]['admin.titre'];
$menuActif = 'admin';
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container">
        <h1><?= htmlspecialchars($traductions[$langue]['admin.titre']) ?></h1>

        <?php if ($erreurs) { ?>
            <div class="alert alert--error">
                <ul>
                    <?php foreach ($erreurs as $erreur) { ?>
                        <li><?= htmlspecialchars($traductions[$langue][$erreur]) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <div class="stats-grid">
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['admin.comptes']) ?></p>
                <p class="stat-card__value"><?= $utilisateursManager->compterUtilisateurs() ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['admin.admins']) ?></p>
                <p class="stat-card__value"><?= $utilisateursManager->compterUtilisateurs(Utilisateur::ROLE_ADMIN) ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['admin.matchs_enregistres']) ?></p>
                <p class="stat-card__value"><?= $matchsManager->compterMatchs() ?></p>
            </div>
        </div>

        <section class="panel section">
            <p class="panel__title"><?= htmlspecialchars($traductions[$langue]['admin.utilisateurs']) ?></p>

            <form class="search-form" method="get" action="admin.php">
                <input type="search" name="recherche" value="<?= htmlspecialchars($recherche) ?>" placeholder="<?= htmlspecialchars($traductions[$langue]['admin.rechercher']) ?>">
                <button class="btn btn--soft btn--small" type="submit"><?= htmlspecialchars($traductions[$langue]['action.rechercher']) ?></button>
            </form>

            <?php if (!$utilisateurs) { ?>
                <p class="hint"><?= htmlspecialchars($traductions[$langue]['admin.aucun_resultat']) ?></p>
            <?php } ?>

            <?php foreach ($utilisateurs as $compte) { ?>
                <div class="user-row">
                    <span>
                        <?= htmlspecialchars($compte->getNomComplet()) ?>
                        · <?= htmlspecialchars($compte->getEmail()) ?>
                        · <?= htmlspecialchars($traductions[$langue]['role.' . $compte->getIdRole()]) ?>
                        · <?= $matchsParUtilisateur[$compte->getId()] ?? 0 ?> <?= htmlspecialchars($traductions[$langue]['stats.matchs_min']) ?>
                    </span>

                    <?php if ($compte->getId() !== $_SESSION['user_id']) { ?>
                        <span class="inline-form">
                            <form class="inline-form" method="post" action="admin.php">
                                <input type="hidden" name="id_utilisateur" value="<?= $compte->getId() ?>">
                                <select name="id_role" aria-label="<?= htmlspecialchars($traductions[$langue]['admin.role']) ?>">
                                    <?php foreach ([Utilisateur::ROLE_JOUEUR, Utilisateur::ROLE_ADMIN] as $idRole) { ?>
                                        <option value="<?= $idRole ?>" <?= $compte->getIdRole() === $idRole ? 'selected' : '' ?>><?= htmlspecialchars($traductions[$langue]['role.' . $idRole]) ?></option>
                                    <?php } ?>
                                </select>
                                <button class="btn btn--green btn--small" type="submit"><?= htmlspecialchars($traductions[$langue]['action.modifier']) ?></button>
                            </form>
                            <a class="btn btn--danger btn--small" href="supprimer-utilisateur.php?id=<?= $compte->getId() ?>"><?= htmlspecialchars($traductions[$langue]['action.supprimer']) ?></a>
                        </span>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
