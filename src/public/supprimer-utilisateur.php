<?php

require __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['role'] !== Utilisateur::ROLE_ADMIN) {
    header('Location: 403.php');
    exit();
}

if (isset($_GET['id'])) {
    $idUtilisateur = (int) $_GET['id'];

    if ($idUtilisateur !== $_SESSION['user_id']) {
        $utilisateursManager->supprimerUtilisateur($idUtilisateur);
    }

    header('Location: admin.php');
    exit();
} else {
    header('Location: admin.php');
    exit();
}
