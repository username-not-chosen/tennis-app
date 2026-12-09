<?php

require __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

http_response_code(403);

$pageTitle = $traductions[$langue]['403.titre'];
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container container--narrow">
        <h1><?= htmlspecialchars($traductions[$langue]['403.titre']) ?></h1>
        <p><?= htmlspecialchars($traductions[$langue]['403.texte']) ?></p>
        <p><a class="btn btn--green" href="index.php"><?= htmlspecialchars($traductions[$langue]['403.retour']) ?></a></p>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
