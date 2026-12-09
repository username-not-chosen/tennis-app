<?php

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

$typeFiltre = (int) ($_GET['type'] ?? 0);

$matchs = [];
foreach ($matchsManager->getMatchsUtilisateur($userId) as $match) {
    if ($typeFiltre === 0 || $match->getIdType() === $typeFiltre) {
        $matchs[] = $match;
    }
}

$pageTitle = $traductions[$langue]['matchs.titre'];
$menuActif = 'matchs';
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container">
        <h1><?= htmlspecialchars($traductions[$langue]['matchs.titre']) ?></h1>

        <nav class="tabs">
            <a class="tab <?= $typeFiltre === 0 ? 'is-active' : '' ?>" href="matchs.php"><?= htmlspecialchars($traductions[$langue]['matchs.tous']) ?></a>
            <a class="tab <?= $typeFiltre === MatchTennis::TYPE_SIMPLE ? 'is-active' : '' ?>" href="matchs.php?type=<?= MatchTennis::TYPE_SIMPLE ?>"><?= htmlspecialchars($traductions[$langue]['type.' . MatchTennis::TYPE_SIMPLE]) ?></a>
            <a class="tab <?= $typeFiltre === MatchTennis::TYPE_DOUBLE ? 'is-active' : '' ?>" href="matchs.php?type=<?= MatchTennis::TYPE_DOUBLE ?>"><?= htmlspecialchars($traductions[$langue]['type.' . MatchTennis::TYPE_DOUBLE]) ?></a>
        </nav>

        <?php require __DIR__ . '/../templates/tableau-matchs.php'; ?>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
