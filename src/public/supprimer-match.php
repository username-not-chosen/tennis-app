<?php

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id'])) {
    $matchsManager->supprimerMatch((int) $_GET['id'], $userId);
}

header('Location: matchs.php');
exit();
