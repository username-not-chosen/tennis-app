<?php

$monCamp = $match->getCampDe($userId) ?? 1;
$autreCamp = $monCamp === 1 ? 2 : 1;

$idsPartenaires = [];
foreach ($match->getParticipantsDuCamp($monCamp) as $participant) {
    if ($participant->getIdUtilisateur() !== $userId) {
        $idsPartenaires[] = $participant->getIdUtilisateur();
    }
}
$idsAdversaires = [];
foreach ($match->getParticipantsDuCamp($autreCamp) as $participant) {
    $idsAdversaires[] = $participant->getIdUtilisateur();
}

$selectsJoueurs = [
    ['nom' => 'camp2[]', 'label' => 'formulaire_match.adversaire_1', 'valeur' => $idsAdversaires[0] ?? null],
    ['nom' => 'camp1[]', 'label' => 'formulaire_match.partenaire', 'valeur' => $idsPartenaires[0] ?? null],
    ['nom' => 'camp2[]', 'label' => 'formulaire_match.adversaire_2', 'valeur' => $idsAdversaires[1] ?? null],
];

$sets = $match->getSets();
?>
<form class="form-card" method="post" action="<?= htmlspecialchars($actionFormulaire) ?>">
    <?php if ($erreurs) { ?>
        <div class="alert alert--error">
            <ul>
                <?php foreach ($erreurs as $erreur) { ?>
                    <li><?= htmlspecialchars($traductions[$langue][$erreur]) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <input type="hidden" name="camp1[]" value="<?= $userId ?>">

    <div class="form-columns">
        <div>
            <label class="field">
                <span><?= htmlspecialchars($traductions[$langue]['match.titre']) ?></span>
                <input type="text" name="titre" value="<?= htmlspecialchars($match->getTitre()) ?>" placeholder="<?= htmlspecialchars($traductions[$langue]['formulaire_match.titre_exemple']) ?>" required maxlength="<?= MatchTennis::TITRE_LONGUEUR_MAX ?>">
            </label>

            <label class="field">
                <span><?= htmlspecialchars($traductions[$langue]['match.description']) ?></span>
                <textarea name="description" rows="3" placeholder="<?= htmlspecialchars($traductions[$langue]['formulaire_match.description_exemple']) ?>"><?= htmlspecialchars((string) $match->getDescription()) ?></textarea>
            </label>

            <div class="field-row">
                <label class="field">
                    <span><?= htmlspecialchars($traductions[$langue]['match.date']) ?></span>
                    <input type="datetime-local" name="date_match" value="<?= htmlspecialchars($match->getDateMatchPourFormulaire()) ?>" required>
                </label>
                <label class="field">
                    <span><?= htmlspecialchars($traductions[$langue]['match.surface']) ?></span>
                    <select name="id_surface" required>
                        <option value="">—</option>
                        <?php foreach ($surfaces as $idSurface) { ?>
                            <option value="<?= $idSurface ?>" <?= $match->getIdSurface() === $idSurface ? 'selected' : '' ?>><?= htmlspecialchars($traductions[$langue]['surface.' . $idSurface]) ?></option>
                        <?php } ?>
                    </select>
                </label>
            </div>
        </div>

        <div>
            <div class="field">
                <span><?= htmlspecialchars($traductions[$langue]['formulaire_match.type']) ?></span>
                <div class="toggle">
                    <?php foreach ([MatchTennis::TYPE_SIMPLE, MatchTennis::TYPE_DOUBLE] as $idType) { ?>
                        <label>
                            <input type="radio" name="id_type" value="<?= $idType ?>" <?= $match->getIdType() === $idType ? 'checked' : '' ?>>
                            <span><?= htmlspecialchars($traductions[$langue]['type.' . $idType]) ?></span>
                        </label>
                    <?php } ?>
                </div>
            </div>

            <?php foreach ($selectsJoueurs as $select) { ?>
                <label class="field">
                    <span><?= htmlspecialchars($traductions[$langue][$select['label']]) ?></span>
                    <select name="<?= $select['nom'] ?>">
                        <option value="">—</option>
                        <?php foreach ($joueurs as $joueur) { ?>
                            <?php if ($joueur->getId() !== $userId) { ?>
                                <option value="<?= $joueur->getId() ?>" <?= $select['valeur'] === $joueur->getId() ? 'selected' : '' ?>><?= htmlspecialchars($joueur->getNomComplet()) ?></option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </label>
            <?php } ?>
        </div>
    </div>

    <span class="field-title"><?= htmlspecialchars($traductions[$langue]['match.score']) ?></span>
    <p class="hint"><?= htmlspecialchars($traductions[$langue]['formulaire_match.score_aide']) ?></p>
    <div class="score-grid">
        <?php foreach ([1 => 'match.toi', 2 => 'match.adversaire'] as $ligne => $label) { ?>
            <span><?= htmlspecialchars($traductions[$langue][$label]) ?></span>
            <?php for ($i = 0; $i < SetMatch::NOMBRE_MAX; $i++) { ?>
                <?php
                $valeur = '';
                if (isset($sets[$i])) {
                    $jeuxMonCamp = $monCamp === 1 ? $sets[$i]->getJeuxCamp1() : $sets[$i]->getJeuxCamp2();
                    $jeuxAutreCamp = $monCamp === 1 ? $sets[$i]->getJeuxCamp2() : $sets[$i]->getJeuxCamp1();
                    $valeur = $ligne === 1 ? $jeuxMonCamp : $jeuxAutreCamp;
                }
                ?>
                <input type="number" name="sets[<?= $i ?>][camp<?= $ligne ?>]" value="<?= $valeur ?>" min="0" max="<?= SetMatch::JEUX_MAX ?>" aria-label="<?= htmlspecialchars($traductions[$langue]['match.set']) ?> <?= $i + 1 ?>">
            <?php } ?>
        <?php } ?>
    </div>

    <div class="field-row field-row--3">
        <label class="field">
            <span><?= htmlspecialchars($traductions[$langue]['match.duree']) ?> <small><?= htmlspecialchars($traductions[$langue]['formulaire_match.duree_aide']) ?></small></span>
            <input type="number" name="duree" value="<?= htmlspecialchars((string) $match->getDuree()) ?>" placeholder="<?= htmlspecialchars($traductions[$langue]['formulaire_match.duree_exemple']) ?>" min="1" max="<?= MatchTennis::DUREE_MAX ?>">
        </label>
        <label class="field">
            <span><?= htmlspecialchars($traductions[$langue]['match.lieu']) ?></span>
            <input type="text" name="lieu" value="<?= htmlspecialchars((string) $match->getLieu()) ?>" placeholder="<?= htmlspecialchars($traductions[$langue]['formulaire_match.lieu_exemple']) ?>" maxlength="<?= MatchTennis::LIEU_LONGUEUR_MAX ?>">
        </label>
        <label class="field">
            <span><?= htmlspecialchars($traductions[$langue]['match.meteo']) ?></span>
            <select name="id_meteo">
                <option value="">—</option>
                <?php foreach ($meteos as $idMeteo) { ?>
                    <option value="<?= $idMeteo ?>" <?= $match->getIdMeteo() === $idMeteo ? 'selected' : '' ?>><?= htmlspecialchars($traductions[$langue]['meteo.' . $idMeteo]) ?></option>
                <?php } ?>
            </select>
        </label>
    </div>

    <div class="form-actions">
        <a class="btn btn--outline btn--small" href="<?= htmlspecialchars($lienAnnuler) ?>"><?= htmlspecialchars($traductions[$langue]['action.annuler']) ?></a>
        <button class="btn btn--green btn--small" type="submit"><?= htmlspecialchars($traductions[$langue]['action.enregistrer']) ?></button>
    </div>
</form>
