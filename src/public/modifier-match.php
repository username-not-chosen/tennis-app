<?php

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

$idMatch = (int) ($_GET['id'] ?? 0);
$match = $matchsManager->getMatchPourUtilisateur($idMatch, $userId);

if (!$match || !$match->estCreePar($userId)) {
    header('Location: 403.php');
    exit();
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $match = new MatchTennis($_POST);
    $match->setId($idMatch);
    $match->setParticipants((array) ($_POST['camp1'] ?? []), (array) ($_POST['camp2'] ?? []));

    $erreurs = $matchsManager->validerMatch($match, $userId);

    if (!$erreurs) {
        $matchsManager->modifierMatch($match, $userId);

        header('Location: match.php?id=' . $idMatch);
        exit();
    }
}

$surfaces = $matchsManager->getSurfaces();
$meteos = $matchsManager->getMeteos();
$joueurs = $utilisateursManager->getUtilisateurs();
$actionFormulaire = 'modifier-match.php?id=' . $idMatch;
$lienAnnuler = 'match.php?id=' . $idMatch;

$pageTitle = $traductions[$langue]['modifier_match.titre'];
$menuActif = 'matchs';
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container">
        <a class="back-link" href="matchs.php">&lt; <?= htmlspecialchars($traductions[$langue]['match.retour']) ?></a>
        <h1><?= htmlspecialchars($traductions[$langue]['modifier_match.titre']) ?></h1>

        <?php require __DIR__ . '/../templates/formulaire-match.php'; ?>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
