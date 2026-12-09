<?php

$pageTitle = $pageTitle ?? 'SetPoint';
$menuActif = $menuActif ?? '';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($langue) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> · SetPoint</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="logo" href="index.php">SetPoint</a>

            <nav class="site-header__nav">
                <?php if (isset($_SESSION['user_id'])) { ?>
                    <a class="nav-link <?= $menuActif === 'tableau-de-bord' ? 'is-active' : '' ?>" href="tableau-de-bord.php"><?= htmlspecialchars($traductions[$langue]['menu.tableau_de_bord']) ?></a>
                    <a class="nav-link <?= $menuActif === 'matchs' ? 'is-active' : '' ?>" href="matchs.php"><?= htmlspecialchars($traductions[$langue]['menu.matchs']) ?></a>
                    <a class="nav-link <?= $menuActif === 'statistiques' ? 'is-active' : '' ?>" href="statistiques.php"><?= htmlspecialchars($traductions[$langue]['menu.statistiques']) ?></a>
                    <a class="nav-link <?= $menuActif === 'nouveau-match' ? 'is-active' : '' ?>" href="creer-match.php"><?= htmlspecialchars($traductions[$langue]['menu.nouveau_match']) ?></a>
                    <?php if ($_SESSION['role'] === Utilisateur::ROLE_ADMIN) { ?>
                        <a class="nav-link <?= $menuActif === 'admin' ? 'is-active' : '' ?>" href="admin.php"><?= htmlspecialchars($traductions[$langue]['menu.admin']) ?></a>
                    <?php } ?>

                    <?php require __DIR__ . '/lang-switch.php'; ?>

                    <a class="avatar-link <?= $menuActif === 'profil' ? 'is-active' : '' ?>" href="profil.php" title="<?= htmlspecialchars($traductions[$langue]['menu.profil']) ?>">
                        <img src="assets/img/avatar.svg" alt="<?= htmlspecialchars($traductions[$langue]['menu.profil']) ?>" width="36" height="36">
                    </a>
                <?php } else { ?>
                    <?php require __DIR__ . '/lang-switch.php'; ?>

                    <a class="btn btn--soft" href="login.php"><?= htmlspecialchars($traductions[$langue]['header.se_connecter']) ?></a>
                    <a class="btn btn--green" href="register.php"><?= htmlspecialchars($traductions[$langue]['header.s_inscrire']) ?></a>
                <?php } ?>
            </nav>
        </div>
    </header>
