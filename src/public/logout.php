<?php

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

session_destroy();
$_SESSION = [];

$pageTitle = $traductions[$langue]['logout.titre'];
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container container--narrow">
        <h1><?= htmlspecialchars($traductions[$langue]['logout.titre']) ?></h1>
        <p><?= htmlspecialchars($traductions[$langue]['logout.texte']) ?></p>
        <p>
            <a class="btn btn--soft" href="index.php"><?= htmlspecialchars($traductions[$langue]['logout.retour']) ?></a>
            <a class="btn btn--green" href="login.php"><?= htmlspecialchars($traductions[$langue]['logout.reconnecter']) ?></a>
        </p>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
