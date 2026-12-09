<?php

class Participation {
    public const NOTE_MIN = 1;
    public const NOTE_MAX = 5;
    public const COMMENTAIRE_LONGUEUR_MAX = 2000;

    private int $idMatch;
    private int $idUtilisateur;
    private int $camp;
    private string $prenom = '';
    private string $nom = '';
    private ?int $note = null;
    private ?string $commentaire = null;

    public function __construct(int $idMatch, int $idUtilisateur, int $camp) {
        $this->idMatch = $idMatch;
        $this->idUtilisateur = $idUtilisateur;
        $this->camp = $camp;
    }

    public static function depuisLigneBd(array $ligne): self {
        $participation = new self((int) $ligne['id_match'], (int) $ligne['id_utilisateur'], (int) $ligne['camp']);
        $participation->prenom = $ligne['prenom'] ?? '';
        $participation->nom = $ligne['nom'] ?? '';
        $participation->setNote($ligne['note'] ?? null);
        $participation->setCommentaire($ligne['commentaire'] ?? null);
        return $participation;
    }

    public function valider(): array {
        $erreurs = [];

        if ($this->note !== null && ($this->note < self::NOTE_MIN || $this->note > self::NOTE_MAX)) {
            $erreurs[] = 'erreur.note';
        }
        if ($this->commentaire !== null && mb_strlen($this->commentaire) > self::COMMENTAIRE_LONGUEUR_MAX) {
            $erreurs[] = 'erreur.commentaire';
        }

        return $erreurs;
    }

    public function getIdMatch(): int {
        return $this->idMatch;
    }

    public function getIdUtilisateur(): int {
        return $this->idUtilisateur;
    }

    public function getCamp(): int {
        return $this->camp;
    }

    public function getNomComplet(): string {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getNote(): ?int {
        return $this->note;
    }

    public function getCommentaire(): ?string {
        return $this->commentaire;
    }

    public function setNote(int|string|null $note): void {
        $note = trim((string) $note);
        $this->note = $note === '' ? null : (int) $note;
    }

    public function setCommentaire(?string $commentaire): void {
        $commentaire = trim((string) $commentaire);
        $this->commentaire = $commentaire === '' ? null : $commentaire;
    }
}
