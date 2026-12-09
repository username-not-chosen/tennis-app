<?php

$tableauReduit = $tableauReduit ?? false;
?>
<?php if (!$matchs) { ?>
    <p class="empty"><?= htmlspecialchars($traductions[$langue]['matchs.aucun']) ?></p>
<?php } else { ?>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th><?= htmlspecialchars($traductions[$langue]['match.date']) ?></th>
                    <th><?= htmlspecialchars($traductions[$langue]['match.match_et_adversaire']) ?></th>
                    <th><?= htmlspecialchars($traductions[$langue]['match.score']) ?></th>
                    <?php if (!$tableauReduit) { ?>
                        <th><?= htmlspecialchars($traductions[$langue]['match.resultat']) ?></th>
                        <th><?= htmlspecialchars($traductions[$langue]['match.surface']) ?></th>
                        <th><?= htmlspecialchars($traductions[$langue]['match.duree']) ?></th>
                    <?php } ?>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($matchs as $match) { ?>
                    <?php
                    $timestamp = strtotime($match->getDateMatch());
                    $nomsAdversaires = [];
                    foreach ($match->getAdversairesDe($userId) as $adversaire) {
                        $nomsAdversaires[] = $adversaire->getNomComplet();
                    }
                    ?>
                    <tr>
                        <td class="table__date"><?= htmlspecialchars(str_replace(['{jour}', '{mois}', '{annee}'], [date('j', $timestamp), $traductions[$langue]['mois.' . date('n', $timestamp)], date('Y', $timestamp)], $traductions[$langue]['format.date_longue'])) ?></td>
                        <td class="table__match">
                            <strong><?= htmlspecialchars($match->getTitre()) ?></strong>
                            <?= htmlspecialchars($traductions[$langue]['match.vs']) ?> <?= htmlspecialchars(implode(' & ', $nomsAdversaires)) ?>
                        </td>
                        <td><strong><?= htmlspecialchars($match->getScoreTextePour($userId)) ?></strong></td>
                        <?php if (!$tableauReduit) { ?>
                            <td>
                                <?php if ($match->estGagnePar($userId)) { ?>
                                    <span class="badge badge--win"><?= htmlspecialchars($traductions[$langue]['match.victoire']) ?></span>
                                <?php } else { ?>
                                    <span class="badge badge--loss"><?= htmlspecialchars($traductions[$langue]['match.defaite']) ?></span>
                                <?php } ?>
                            </td>
                            <td><span class="surface-pill surface-<?= $match->getIdSurface() ?>"><?= htmlspecialchars($traductions[$langue]['surface.' . $match->getIdSurface()]) ?></span></td>
                            <td><?= htmlspecialchars($match->getDureeTexte()) ?></td>
                        <?php } ?>
                        <td><a class="arrow-link" href="match.php?id=<?= $match->getId() ?>" aria-label="<?= htmlspecialchars($traductions[$langue]['match.voir']) ?>">→</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>
