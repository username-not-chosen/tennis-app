<?php

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

$periodes = [
    'global' => null,
    'saison' => date('Y-01-01'),
    'mois' => date('Y-m-01'),
];
$periode = $_GET['periode'] ?? 'global';
if (!array_key_exists($periode, $periodes)) {
    $periode = 'global';
}
$depuis = $periodes[$periode];

$resume = $statistiquesManager->getResume($userId, $depuis);
$ceMois = $statistiquesManager->getResume($userId, date('Y-m-01'));
$parSurface = $statistiquesManager->getParSurface($userId, $depuis);
$parType = $statistiquesManager->getParType($userId, $depuis);
$parMois = $statistiquesManager->getTempsDeJeuParMois($userId);

$pageTitle = $traductions[$langue]['statistiques.titre'];
$menuActif = 'statistiques';
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container">
        <h1><?= htmlspecialchars($traductions[$langue]['statistiques.titre']) ?></h1>

        <nav class="tabs">
            <?php foreach ($periodes as $cle => $date) { ?>
                <a class="tab <?= $periode === $cle ? 'is-active' : '' ?>" href="statistiques.php?periode=<?= $cle ?>"><?= htmlspecialchars($traductions[$langue]['statistiques.periode_' . $cle]) ?></a>
            <?php } ?>
        </nav>

        <div class="stats-grid">
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['stats.victoires']) ?></p>
                <p class="stat-card__value"><?= $resume['taux_victoire'] ?>%</p>
                <p class="stat-card__sub"><?= $resume['victoires'] ?> <?= htmlspecialchars($traductions[$langue]['stats.victoires_min']) ?> / <?= $resume['total'] ?> <?= htmlspecialchars($traductions[$langue]['stats.matchs_min']) ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['stats.matchs_joues']) ?></p>
                <p class="stat-card__value"><?= $resume['total'] ?></p>
                <p class="stat-card__sub"><?= $parType[MatchTennis::TYPE_SIMPLE]['total'] ?> <?= htmlspecialchars($traductions[$langue]['stats.simples_min']) ?> / <?= $parType[MatchTennis::TYPE_DOUBLE]['total'] ?> <?= htmlspecialchars($traductions[$langue]['stats.doubles_min']) ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['stats.temps_de_jeu']) ?></p>
                <p class="stat-card__value"><?= intdiv($resume['duree_totale'], 60) ?>h<?= sprintf('%02d', $resume['duree_totale'] % 60) ?></p>
                <p class="stat-card__sub"><?= htmlspecialchars($traductions[$langue]['statistiques.dont']) ?> <?= intdiv($ceMois['duree_totale'], 60) ?>h<?= sprintf('%02d', $ceMois['duree_totale'] % 60) ?> <?= htmlspecialchars($traductions[$langue]['tableau_de_bord.ce_mois_ci']) ?></p>
            </div>
        </div>

        <?php if ($resume['total'] === 0) { ?>
            <p class="empty section"><?= htmlspecialchars($traductions[$langue]['statistiques.aucune']) ?></p>
        <?php } else { ?>
            <div class="stats-columns">
                <section class="panel">
                    <p class="panel__title"><?= htmlspecialchars($traductions[$langue]['statistiques.par_surface']) ?></p>
                    <div class="surface-stats">
                        <?php foreach ($parSurface as $ligne) { ?>
                            <span><?= htmlspecialchars($traductions[$langue]['surface.' . $ligne['id_surface']]) ?></span>
                            <span class="progress"><span class="progress__bar progress__bar--<?= $ligne['id_surface'] ?>" style="width: <?= $ligne['taux_victoire'] ?>%"></span></span>
                            <span><?= $ligne['taux_victoire'] ?>%</span>
                        <?php } ?>
                    </div>
                </section>

                <section class="panel">
                    <p class="panel__title"><?= htmlspecialchars($traductions[$langue]['statistiques.par_type']) ?></p>
                    <div class="type-cards">
                        <?php foreach ($parType as $idType => $ligne) { ?>
                            <div class="type-card">
                                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['type.' . $idType]) ?></p>
                                <p class="stat-card__value"><?= $ligne['total'] ?></p>
                                <p class="stat-card__sub"><?= $ligne['taux_victoire'] ?> % <?= htmlspecialchars($traductions[$langue]['statistiques.de_victoires']) ?></p>
                            </div>
                        <?php } ?>
                    </div>
                </section>
            </div>
        <?php } ?>

        <?php if ($parMois) { ?>
            <section class="panel section">
                <p class="panel__title"><?= htmlspecialchars($traductions[$langue]['statistiques.par_mois']) ?></p>
                <table class="table">
                    <thead>
                        <tr>
                            <th><?= htmlspecialchars($traductions[$langue]['stats.mois']) ?></th>
                            <th><?= htmlspecialchars($traductions[$langue]['stats.matchs']) ?></th>
                            <th><?= htmlspecialchars($traductions[$langue]['stats.temps_de_jeu']) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($parMois as $ligne) { ?>
                            <tr>
                                <td><?= htmlspecialchars($traductions[$langue]['mois.' . $ligne['mois']]) ?> <?= $ligne['annee'] ?></td>
                                <td><?= $ligne['total'] ?></td>
                                <td><?= intdiv($ligne['duree'], 60) ?>h<?= sprintf('%02d', $ligne['duree'] % 60) ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </section>
        <?php } ?>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
