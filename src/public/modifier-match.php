<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

$idMatch = (int) ($_GET['id'] ?? 0);
$match = $matchsManager->getMatchPourUtilisateur($idMatch, $userId);

if (!$match || !$match->estCreePar($userId)) {
    header('Location: 403.php');
    exit();
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $match = new MatchTennis($_POST);
    $match->setId($idMatch);
    $match->setParticipants((array) ($_POST['camp1'] ?? []), (array) ($_POST['camp2'] ?? []));

    $erreurs = $matchsManager->validerMatch($match, $userId);

    if (!$erreurs) {
        $nouveauxParticipants = $matchsManager->modifierMatch($match, $userId);

        $campCreateur = $match->getCampDe($userId);
        $timestamp = strtotime($match->getDateMatch());

        foreach ($nouveauxParticipants as $idDestinataire) {
            if ($idDestinataire === $userId) {
                continue;
            }

            $destinataire = $utilisateursManager->getUtilisateurParId($idDestinataire);
            $langueMail = $destinataire->getLangue();
            $role = $match->getCampDe($idDestinataire) === $campCreateur ? 'mail.match.partenaire' : 'mail.match.adversaire';
            $dateMail = str_replace(['{jour}', '{mois}', '{annee}'], [date('j', $timestamp), $traductions[$langueMail]['mois.' . date('n', $timestamp)], date('Y', $timestamp)], $traductions[$langueMail]['format.date_longue']);
            $sujet = str_replace('{titre}', $match->getTitre(), $traductions[$langueMail]['mail.match.sujet']);
            $corps = str_replace(
                ['{prenom}', '{createur}', '{role}', '{titre}', '{date}'],
                [$destinataire->getPrenom(), $_SESSION['prenom'] . ' ' . $_SESSION['nom'], $traductions[$langueMail][$role], $match->getTitre(), $dateMail],
                $traductions[$langueMail]['mail.match.corps']
            );

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = $configMail['host'];
                $mail->Port = filter_var($configMail['port'], FILTER_VALIDATE_INT);
                $mail->SMTPAuth = filter_var($configMail['authentication'], FILTER_VALIDATE_BOOLEAN);
                if ($mail->SMTPAuth) {
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Username = $configMail['username'];
                    $mail->Password = $configMail['password'];
                }
                $mail->CharSet = "UTF-8";
                $mail->Encoding = "base64";

                $mail->setFrom($configMail['from_email'], $configMail['from_name']);
                $mail->addAddress($destinataire->getEmail(), $destinataire->getNomComplet());

                $mail->isHTML(true);
                $mail->Subject = $sujet;
                $mail->Body = nl2br(htmlspecialchars($corps));
                $mail->AltBody = $corps;

                $mail->send();
            } catch (Exception $e) {
                error_log($mail->ErrorInfo);
            }
        }

        header('Location: match.php?id=' . $idMatch);
        exit();
    }
}

$surfaces = $matchsManager->getSurfaces();
$meteos = $matchsManager->getMeteos();
$joueurs = $utilisateursManager->getUtilisateurs();
$actionFormulaire = 'modifier-match.php?id=' . $idMatch;
$lienAnnuler = 'match.php?id=' . $idMatch;

$pageTitle = $traductions[$langue]['modifier_match.titre'];
$menuActif = 'matchs';
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container">
        <a class="back-link" href="matchs.php">&lt; <?= htmlspecialchars($traductions[$langue]['match.retour']) ?></a>
        <h1><?= htmlspecialchars($traductions[$langue]['modifier_match.titre']) ?></h1>

        <?php require __DIR__ . '/../templates/formulaire-match.php'; ?>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
