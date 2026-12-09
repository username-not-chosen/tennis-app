<?php

class StatistiquesManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getResume(int $idUtilisateur, ?string $depuis = null, ?string $jusqua = null): array {
        $parametres = ['id_utilisateur' => $idUtilisateur];
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) AS total,
                    COALESCE(SUM(p.camp = m.camp_vainqueur), 0) AS victoires,
                    COALESCE(SUM(m.duree), 0) AS duree_totale
             FROM participations p
             JOIN matchs m ON m.id_match = p.id_match
             WHERE p.id_utilisateur = :id_utilisateur' . $this->conditionPeriode($depuis, $jusqua, $parametres)
        );
        $stmt->execute($parametres);
        $ligne = $stmt->fetch();

        $total = (int) $ligne['total'];
        $victoires = (int) $ligne['victoires'];

        return [
            'total' => $total,
            'victoires' => $victoires,
            'defaites' => $total - $victoires,
            'taux_victoire' => $total > 0 ? (int) round($victoires * 100 / $total) : 0,
            'duree_totale' => (int) $ligne['duree_totale'],
        ];
    }

    public function getParSurface(int $idUtilisateur, ?string $depuis = null, ?string $jusqua = null): array {
        $parametres = ['id_utilisateur' => $idUtilisateur];
        $stmt = $this->pdo->prepare(
            'SELECT m.id_surface,
                    COUNT(*) AS total,
                    SUM(p.camp = m.camp_vainqueur) AS victoires
             FROM participations p
             JOIN matchs m ON m.id_match = p.id_match
             WHERE p.id_utilisateur = :id_utilisateur' . $this->conditionPeriode($depuis, $jusqua, $parametres) . '
             GROUP BY m.id_surface
             ORDER BY total DESC, m.id_surface'
        );
        $stmt->execute($parametres);

        $resultats = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $total = (int) $ligne['total'];
            $victoires = (int) $ligne['victoires'];
            $resultats[] = [
                'id_surface' => (int) $ligne['id_surface'],
                'total' => $total,
                'victoires' => $victoires,
                'taux_victoire' => (int) round($victoires * 100 / $total),
            ];
        }
        return $resultats;
    }

    public function getParType(int $idUtilisateur, ?string $depuis = null, ?string $jusqua = null): array {
        $parametres = ['id_utilisateur' => $idUtilisateur];
        $stmt = $this->pdo->prepare(
            'SELECT m.id_type,
                    COUNT(*) AS total,
                    SUM(p.camp = m.camp_vainqueur) AS victoires
             FROM participations p
             JOIN matchs m ON m.id_match = p.id_match
             WHERE p.id_utilisateur = :id_utilisateur' . $this->conditionPeriode($depuis, $jusqua, $parametres) . '
             GROUP BY m.id_type'
        );
        $stmt->execute($parametres);

        $resultats = [];
        foreach ([MatchTennis::TYPE_SIMPLE, MatchTennis::TYPE_DOUBLE] as $idType) {
            $resultats[$idType] = ['total' => 0, 'victoires' => 0, 'taux_victoire' => 0];
        }
        foreach ($stmt->fetchAll() as $ligne) {
            $total = (int) $ligne['total'];
            $victoires = (int) $ligne['victoires'];
            $resultats[(int) $ligne['id_type']] = [
                'total' => $total,
                'victoires' => $victoires,
                'taux_victoire' => (int) round($victoires * 100 / $total),
            ];
        }
        return $resultats;
    }

    public function getTempsDeJeuParMois(int $idUtilisateur): array {
        $stmt = $this->pdo->prepare(
            'SELECT YEAR(m.date_match) AS annee,
                    MONTH(m.date_match) AS mois,
                    COUNT(*) AS total,
                    COALESCE(SUM(m.duree), 0) AS duree
             FROM participations p
             JOIN matchs m ON m.id_match = p.id_match
             WHERE p.id_utilisateur = :id_utilisateur
             GROUP BY YEAR(m.date_match), MONTH(m.date_match)
             ORDER BY annee DESC, mois DESC'
        );
        $stmt->execute(['id_utilisateur' => $idUtilisateur]);

        $resultats = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $resultats[] = [
                'annee' => (int) $ligne['annee'],
                'mois' => (int) $ligne['mois'],
                'total' => (int) $ligne['total'],
                'duree' => (int) $ligne['duree'],
            ];
        }
        return $resultats;
    }

    public function getSerieEnCours(int $idUtilisateur): array {
        $stmt = $this->pdo->prepare(
            'SELECT p.camp = m.camp_vainqueur AS victoire
             FROM participations p
             JOIN matchs m ON m.id_match = p.id_match
             WHERE p.id_utilisateur = :id_utilisateur
             ORDER BY m.date_match DESC'
        );
        $stmt->execute(['id_utilisateur' => $idUtilisateur]);
        $resultats = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (!$resultats) {
            return ['nombre' => 0, 'victoire' => true];
        }

        $victoire = (bool) $resultats[0];
        $nombre = 0;
        foreach ($resultats as $resultat) {
            if ((bool) $resultat !== $victoire) {
                break;
            }
            $nombre++;
        }

        return ['nombre' => $nombre, 'victoire' => $victoire];
    }

    private function conditionPeriode(?string $depuis, ?string $jusqua, array &$parametres): string {
        $condition = '';
        if ($depuis !== null) {
            $condition .= ' AND m.date_match >= :depuis';
            $parametres['depuis'] = $depuis;
        }
        if ($jusqua !== null) {
            $condition .= ' AND m.date_match < :jusqua';
            $parametres['jusqua'] = $jusqua;
        }
        return $condition;
    }
}
