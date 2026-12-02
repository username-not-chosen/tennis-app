<?php

require __DIR__ . '/../bootstrap.php';

$messageBienvenue = null;
if ($utilisateur && !empty($_SESSION['afficher_bienvenue'])) {
    $messageBienvenue = str_replace(
        ['{prenom}', '{nom}'],
        [$utilisateur['prenom'], $utilisateur['nom']],
        $traductions[$langue]['accueil.bienvenue']
    );
    unset($_SESSION['afficher_bienvenue']);
}

$pageTitle = $traductions[$langue]['accueil.titre_page'];
require __DIR__ . '/../templates/header.php';
?>

<main>
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__text">
                <h1 class="hero__title">SetPoint</h1>
                <p class="hero__tagline"><?= htmlspecialchars($traductions[$langue]['accueil.slogan']) ?></p>
                <?php if (!$utilisateur) { ?>
                    <a class="btn btn--lime" href="login.php"><?= htmlspecialchars($traductions[$langue]['header.se_connecter']) ?></a>
                <?php } ?>
            </div>
            <img class="hero__ball" src="assets/img/balle.svg" alt="" width="238" height="238">
        </div>
    </section>

    <section class="feature">
        <div class="container feature__inner">
            <div class="feature__text">
                <h2><?= htmlspecialchars($traductions[$langue]['accueil.feature1.titre']) ?></h2>
                <p><?= htmlspecialchars($traductions[$langue]['accueil.feature1.texte']) ?></p>
            </div>

            <div class="illu" aria-hidden="true">
                <img class="illu__ball" src="assets/img/balle.svg" alt="">
                <div class="card score-card">
                    <p class="score-card__title"><?= htmlspecialchars($traductions[$langue]['accueil.demo.titre_match']) ?></p>
                    <p class="score-card__meta"><?= htmlspecialchars($traductions[$langue]['accueil.demo.meta']) ?></p>
                    <div class="score-card__row">
                        <span class="score-card__player is-bold"><?= htmlspecialchars($traductions[$langue]['accueil.demo.toi']) ?></span>
                        <span class="set is-won">6</span><span class="set is-won">3</span><span class="set is-won">7</span>
                    </div>
                    <div class="score-card__row">
                        <span class="score-card__player">Lucas M.</span>
                        <span class="set">4</span><span class="set">6</span><span class="set">5</span>
                    </div>
                    <div class="score-card__footer">
                        <span class="badge badge--win"><?= htmlspecialchars($traductions[$langue]['accueil.demo.victoire']) ?></span>
                        <span class="score-card__duration">1h36</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="feature feature--reverse">
        <div class="container feature__inner">
            <div class="feature__text">
                <h2><?= htmlspecialchars($traductions[$langue]['accueil.feature2.titre']) ?></h2>
                <p><?= htmlspecialchars($traductions[$langue]['accueil.feature2.texte']) ?></p>
            </div>

            <div class="illu" aria-hidden="true">
                <img class="illu__ball illu__ball--small" src="assets/img/balle.svg" alt="">
                <div class="card chart-card">
                    <p class="chart-card__label"><?= htmlspecialchars($traductions[$langue]['accueil.demo.taux_victoire']) ?></p>
                    <p class="chart-card__value">58% <span class="chip">+5%</span></p>
                    <div class="chart-card__bars">
                        <?php
                        $hauteurs = [40, 51, 45, 68, 80, 100];
                        foreach ($traductions[$langue]['accueil.demo.mois'] as $i => $mois) {
                            $classe = $i === count($hauteurs) - 1 ? 'bar bar--highlight' : 'bar';
                        ?>
                            <div class="<?= $classe ?>" style="--h: <?= $hauteurs[$i] ?>%"><span><?= htmlspecialchars($mois) ?></span></div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php if ($messageBienvenue) { ?>
    <script>
        alert(<?= json_encode($messageBienvenue, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>);
    </script>
<?php } ?>

<?php require __DIR__ . '/../templates/footer.php'; ?>
