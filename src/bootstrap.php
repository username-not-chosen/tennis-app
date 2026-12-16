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

require __DIR__ . '/PHPMailer/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/PHPMailer/SMTP.php';

$database = new Database(__DIR__ . '/config/database.ini');
$pdo = $database->getPdo();

$utilisateursManager = new UtilisateursManager($pdo);
$matchsManager = new MatchsManager($pdo);
$statistiquesManager = new StatistiquesManager($pdo);

const MAIL_CONFIGURATION_FILE = __DIR__ . '/config/mail.ini';

$configMail = parse_ini_file(MAIL_CONFIGURATION_FILE, true);

if (!$configMail) {
    throw new Exception('Erreur lors de la lecture du fichier de configuration : ' . MAIL_CONFIGURATION_FILE);
}

require __DIR__ . '/i18n/i18n.php';
