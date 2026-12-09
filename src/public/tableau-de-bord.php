<?php

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

$debutMois = date('Y-m-01');
$debutMoisPrecedent = date('Y-m-01', strtotime('first day of last month'));
$debutSaison = date('Y-01-01');

$global = $statistiquesManager->getResume($userId);
$ceMois = $statistiquesManager->getResume($userId, $debutMois);
$moisPrecedent = $statistiquesManager->getResume($userId, $debutMoisPrecedent, $debutMois);
$saison = $statistiquesManager->getResume($userId, $debutSaison);
$parType = $statistiquesManager->getParType($userId);
$surfacesDuMois = $statistiquesManager->getParSurface($userId, $debutMois);
$serie = $statistiquesManager->getSerieEnCours($userId);
$matchs = $matchsManager->getMatchsUtilisateur($userId, 5);

$nomMois = $traductions[$langue]['mois.' . date('n')];
$tauxSimple = $global['total'] > 0 ? (int) round($parType[MatchTennis::TYPE_SIMPLE]['total'] * 100 / $global['total']) : 0;
$evolutionTaux = $ceMois['taux_victoire'] - $moisPrecedent['taux_victoire'];

$pageTitle = $traductions[$langue]['tableau_de_bord.titre'];
$menuActif = 'tableau-de-bord';
$tableauReduit = true;
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container">
        <h1><?= htmlspecialchars($traductions[$langue]['tableau_de_bord.bonjour']) ?> <?= htmlspecialchars($_SESSION['prenom']) ?></h1>
        <p class="page__subtitle"><?= htmlspecialchars($traductions[$langue]['tableau_de_bord.sous_titre']) ?></p>

        <div class="stats-grid">
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['stats.matchs_joues']) ?></p>
                <p class="stat-card__value"><?= $global['total'] ?></p>
                <p class="stat-card__sub">+<?= $ceMois['total'] ?> <?= htmlspecialchars($traductions[$langue]['tableau_de_bord.ce_mois_ci']) ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['stats.taux_victoire']) ?></p>
                <p class="stat-card__value"><?= $global['taux_victoire'] ?>%</p>
                <p class="stat-card__sub">
                    <?php if ($ceMois['total'] > 0 && $moisPrecedent['total'] > 0) { ?>
                        <?= $evolutionTaux >= 0 ? '+' : '' ?><?= $evolutionTaux ?>% <?= htmlspecialchars($traductions[$langue]['tableau_de_bord.vs_mois_dernier']) ?>
                    <?php } else { ?>
                        <?= $global['victoires'] ?> <?= htmlspecialchars($traductions[$langue]['stats.victoires_min']) ?> / <?= $global['total'] ?> <?= htmlspecialchars($traductions[$langue]['stats.matchs_min']) ?>
                    <?php } ?>
                </p>
            </div>
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['stats.temps_de_jeu']) ?> · <?= htmlspecialchars($nomMois) ?></p>
                <p class="stat-card__value"><?= intdiv($ceMois['duree_totale'], 60) ?>h<?= sprintf('%02d', $ceMois['duree_totale'] % 60) ?></p>
                <p class="stat-card__sub"><?= intdiv($saison['duree_totale'], 60) ?>h<?= sprintf('%02d', $saison['duree_totale'] % 60) ?> <?= htmlspecialchars($traductions[$langue]['tableau_de_bord.cette_saison']) ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-card__label"><?= htmlspecialchars($traductions[$langue]['stats.simple_double']) ?></p>
                <p class="stat-card__value"><?= $parType[MatchTennis::TYPE_SIMPLE]['total'] ?>/<?= $parType[MatchTennis::TYPE_DOUBLE]['total'] ?></p>
                <p class="stat-card__sub"><?= $tauxSimple ?>% <?= htmlspecialchars($traductions[$langue]['tableau_de_bord.en_simple']) ?></p>
            </div>
        </div>

        <div class="dash-grid">
            <section class="panel">
                <p class="panel__title"><?= htmlspecialchars($traductions[$langue]['tableau_de_bord.matchs_recents']) ?></p>
                <?php require __DIR__ . '/../templates/tableau-matchs.php'; ?>
            </section>

            <section class="panel month-overview">
                <p class="panel__title"><?= htmlspecialchars($traductions[$langue]['tableau_de_bord.apercu_du_mois']) ?></p>
                <p><?= htmlspecialchars($nomMois) ?> <?= date('Y') ?></p>
                <p><?= $ceMois['total'] ?> <?= htmlspecialchars($traductions[$langue]['stats.matchs_min']) ?> · <?= $ceMois['victoires'] ?> <?= htmlspecialchars($traductions[$langue]['stats.victoires_min']) ?> · <?= $ceMois['defaites'] ?> <?= htmlspecialchars($traductions[$langue]['stats.defaites_min']) ?></p>
                <?php if ($surfacesDuMois) { ?>
                    <p><?= htmlspecialchars($traductions[$langue]['tableau_de_bord.surface_favorite']) ?> : <?= htmlspecialchars($traductions[$langue]['surface.' . $surfacesDuMois[0]['id_surface']]) ?></p>
                <?php } ?>
                <?php if ($serie['nombre'] > 0) { ?>
                    <p><?= htmlspecialchars($traductions[$langue]['tableau_de_bord.serie_en_cours']) ?> : <?= $serie['nombre'] ?> <?= htmlspecialchars($traductions[$langue][$serie['victoire'] ? 'stats.victoires_min' : 'stats.defaites_min']) ?></p>
                <?php } ?>
            </section>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
