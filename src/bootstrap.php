<?php

session_start();

require __DIR__ . '/classes/Database.php';
require __DIR__ . '/classes/Utilisateur.php';
require __DIR__ . '/classes/UtilisateursManager.php';
require __DIR__ . '/classes/SetMatch.php';
require __DIR__ . '/classes/Participation.php';
require __DIR__ . '/classes/MatchTennis.php';
require __DIR__ . '/classes/MatchsManager.php';
require __DIR__ . '/classes/StatistiquesManager.php';

$database = new Database(__DIR__ . '/config/database.ini');
$pdo = $database->getPdo();

$utilisateursManager = new UtilisateursManager($pdo);
$matchsManager = new MatchsManager($pdo);
$statistiquesManager = new StatistiquesManager($pdo);

require __DIR__ . '/i18n/i18n.php';
