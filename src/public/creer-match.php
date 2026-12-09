<?php

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

$match = new MatchTennis();
$match->setParticipants([$userId], []);
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $match = new MatchTennis($_POST);
    $match->setParticipants((array) ($_POST['camp1'] ?? []), (array) ($_POST['camp2'] ?? []));

    $erreurs = $matchsManager->validerMatch($match, $userId);

    if (!$erreurs) {
        $idMatch = $matchsManager->ajouterMatch($match, $userId);

        header('Location: match.php?id=' . $idMatch);
        exit();
    }
}

$surfaces = $matchsManager->getSurfaces();
$meteos = $matchsManager->getMeteos();
$joueurs = $utilisateursManager->getUtilisateurs();
$actionFormulaire = 'creer-match.php';
$lienAnnuler = 'matchs.php';

$pageTitle = $traductions[$langue]['creer_match.titre'];
$menuActif = 'nouveau-match';
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container">
        <a class="back-link" href="matchs.php">&lt; <?= htmlspecialchars($traductions[$langue]['match.retour']) ?></a>
        <h1><?= htmlspecialchars($traductions[$langue]['creer_match.titre']) ?></h1>

        <?php require __DIR__ . '/../templates/formulaire-match.php'; ?>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
