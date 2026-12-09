<?php

require __DIR__ . '/../bootstrap.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: login.php');
    exit();
}

$idMatch = (int) ($_GET['id'] ?? 0);
$match = $matchsManager->getMatchPourUtilisateur($idMatch, $userId);

if (!$match) {
    header('Location: 403.php');
    exit();
}

$participation = $matchsManager->getParticipation($idMatch, $userId);
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $participation->setNote($_POST['note'] ?? '');
    $participation->setCommentaire($_POST['commentaire'] ?? '');

    $erreurs = $participation->valider();

    if (!$erreurs) {
        $matchsManager->modifierParticipation($participation);
        $_SESSION['message_succes'] = 'match.note_enregistree';

        header('Location: match.php?id=' . $idMatch);
        exit();
    }
}

$messageSucces = $_SESSION['message_succes'] ?? null;
unset($_SESSION['message_succes']);

$monCamp = $match->getCampDe($userId);
$campsAffiches = [$monCamp, $monCamp === 1 ? 2 : 1];
$timestamp = strtotime($match->getDateMatch());
$dateTexte = str_replace(['{jour}', '{mois}', '{annee}'], [date('j', $timestamp), $traductions[$langue]['mois.' . date('n', $timestamp)], date('Y', $timestamp)], $traductions[$langue]['format.date_longue']);

$pageTitle = $match->getTitre();
$menuActif = 'matchs';
require __DIR__ . '/../templates/header.php';
?>

<main class="page">
    <div class="container">
        <a class="back-link" href="matchs.php">&lt; <?= htmlspecialchars($traductions[$langue]['match.retour']) ?></a>

        <div class="page__header">
            <h1><?= htmlspecialchars($traductions[$langue]['match.detail_titre']) ?></h1>
            <?php if ($match->estCreePar($userId)) { ?>
                <div class="page__actions">
                    <a class="btn btn--danger" href="supprimer-match.php?id=<?= $match->getId() ?>"><?= htmlspecialchars($traductions[$langue]['action.supprimer']) ?></a>
                    <a class="btn btn--green btn--green-bold" href="modifier-match.php?id=<?= $match->getId() ?>"><?= htmlspecialchars($traductions[$langue]['action.modifier']) ?></a>
                </div>
            <?php } ?>
        </div>

        <?php if ($messageSucces) { ?>
            <p class="alert alert--success"><?= htmlspecialchars($traductions[$langue][$messageSucces]) ?></p>
        <?php } ?>

        <div class="detail-grid">
            <section class="panel">
                <h2><?= htmlspecialchars($traductions[$langue]['match.informations']) ?></h2>

                <div class="match-head">
                    <h3><?= htmlspecialchars($match->getTitre()) ?></h3>
                    <span class="chip"><?= htmlspecialchars(str_replace('{n}', (string) (count($match->getParticipants()) - 1), $traductions[$langue]['match.partage_avec'])) ?></span>
                </div>
                <?php if ($match->getDescription()) { ?>
                    <p class="description"><?= nl2br(htmlspecialchars($match->getDescription())) ?></p>
                <?php } ?>

                <div class="match-meta">
                    <span><?= htmlspecialchars($traductions[$langue]['type.' . $match->getIdType()]) ?></span>
                    <span><?= htmlspecialchars($dateTexte) ?> · <?= date('H:i', $timestamp) ?></span>
                </div>

                <?php foreach ($campsAffiches as $camp) { ?>
                    <div class="player-row">
                        <img src="assets/img/avatar.svg" alt="" width="28" height="28">
                        <div class="player-row__label">
                            <strong><?= htmlspecialchars($traductions[$langue][$camp === $monCamp ? 'match.toi' : 'match.adversaire']) ?></strong>
                            <?php foreach ($match->getParticipantsDuCamp($camp) as $participant) { ?>
                                <?= htmlspecialchars($participant->getNomComplet()) ?><br>
                            <?php } ?>
                        </div>
                        <div class="player-row__sets">
                            <?php foreach ($match->getSets() as $set) { ?>
                                <span class="<?= $set->getCampGagnant() === $camp ? '' : 'is-lost' ?>"><?= $camp === 1 ? $set->getJeuxCamp1() : $set->getJeuxCamp2() ?></span>
                            <?php } ?>
                        </div>
                        <?php if ($match->getCampVainqueur() === $camp) { ?>
                            <span class="badge badge--win"><?= htmlspecialchars($traductions[$langue]['match.victoire']) ?></span>
                        <?php } else { ?>
                            <span class="badge badge--loss"><?= htmlspecialchars($traductions[$langue]['match.defaite']) ?></span>
                        <?php } ?>
                    </div>
                <?php } ?>

                <div class="info-tiles">
                    <div class="tile">
                        <p class="tile__label"><?= htmlspecialchars($traductions[$langue]['match.duree']) ?></p>
                        <p class="tile__value"><?= $match->getDuree() ? htmlspecialchars($match->getDureeTexte()) : '—' ?></p>
                    </div>
                    <div class="tile">
                        <p class="tile__label"><?= htmlspecialchars($traductions[$langue]['match.lieu']) ?></p>
                        <p class="tile__value"><?= htmlspecialchars($match->getLieu() ?? '—') ?></p>
                    </div>
                    <div class="tile">
                        <p class="tile__label"><?= htmlspecialchars($traductions[$langue]['match.surface']) ?></p>
                        <p class="tile__value"><?= htmlspecialchars($traductions[$langue]['surface.' . $match->getIdSurface()]) ?></p>
                    </div>
                    <div class="tile">
                        <p class="tile__label"><?= htmlspecialchars($traductions[$langue]['match.meteo']) ?></p>
                        <p class="tile__value"><?= $match->getIdMeteo() ? htmlspecialchars($traductions[$langue]['meteo.' . $match->getIdMeteo()]) : '—' ?></p>
                    </div>
                </div>
            </section>

            <form class="panel" method="post" action="match.php?id=<?= $match->getId() ?>">
                <h2><?= htmlspecialchars($traductions[$langue]['match.ma_note']) ?></h2>
                <span class="chip"><?= htmlspecialchars($traductions[$langue]['match.visible_par_vous']) ?></span>

                <?php if ($erreurs) { ?>
                    <div class="alert alert--error section">
                        <ul>
                            <?php foreach ($erreurs as $erreur) { ?>
                                <li><?= htmlspecialchars($traductions[$langue][$erreur]) ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <span class="field-title"><?= htmlspecialchars($traductions[$langue]['match.note']) ?></span>
                <div class="rating">
                    <?php for ($note = Participation::NOTE_MAX; $note >= Participation::NOTE_MIN; $note--) { ?>
                        <input type="radio" id="note-<?= $note ?>" name="note" value="<?= $note ?>" <?= $participation->getNote() === $note ? 'checked' : '' ?>>
                        <label for="note-<?= $note ?>" title="<?= $note ?> / <?= Participation::NOTE_MAX ?>"></label>
                    <?php } ?>
                </div>
                <label class="rating-clear">
                    <input type="radio" name="note" value="" <?= $participation->getNote() === null ? 'checked' : '' ?>>
                    <?= htmlspecialchars($traductions[$langue]['match.sans_note']) ?>
                </label>

                <label class="field">
                    <span class="field-title"><?= htmlspecialchars($traductions[$langue]['match.commentaire']) ?></span>
                    <textarea name="commentaire" rows="5" maxlength="<?= Participation::COMMENTAIRE_LONGUEUR_MAX ?>"><?= htmlspecialchars((string) $participation->getCommentaire()) ?></textarea>
                </label>

                <button class="btn btn--green btn--block" type="submit"><?= htmlspecialchars($traductions[$langue]['action.enregistrer']) ?></button>
            </form>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../templates/footer.php'; ?>
