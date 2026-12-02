<?php

$pageTitle = $pageTitle ?? 'SetPoint';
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
                <?php require __DIR__ . '/lang-switch.php'; ?>

                <?php if ($utilisateur) { ?>
                    <span class="site-header__hello"><?= htmlspecialchars($traductions[$langue]['header.bonjour']) ?> <?= htmlspecialchars($utilisateur['prenom']) ?></span>
                    <a class="btn btn--soft" href="logout.php"><?= htmlspecialchars($traductions[$langue]['header.se_deconnecter']) ?></a>
                <?php } else { ?>
                    <a class="btn btn--soft" href="login.php"><?= htmlspecialchars($traductions[$langue]['header.se_connecter']) ?></a>
                    <a class="btn btn--green" href="register.php"><?= htmlspecialchars($traductions[$langue]['header.s_inscrire']) ?></a>
                <?php } ?>
            </nav>
        </div>
    </header>
