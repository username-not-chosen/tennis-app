<?php

class SetMatch {
    public const NOMBRE_MAX = 5;
    public const JEUX_MAX = 7;

    private int $numero;
    private int $jeuxCamp1;
    private int $jeuxCamp2;

    public function __construct(int $numero, int $jeuxCamp1, int $jeuxCamp2) {
        $this->numero = $numero;
        $this->jeuxCamp1 = $jeuxCamp1;
        $this->jeuxCamp2 = $jeuxCamp2;
    }

    public static function depuisLigneBd(array $ligne): self {
        return new self((int) $ligne['numero_set'], (int) $ligne['jeux_camp1'], (int) $ligne['jeux_camp2']);
    }

    public function valider(): array {
        $erreurs = [];

        if ($this->jeuxCamp1 < 0 || $this->jeuxCamp1 > self::JEUX_MAX || $this->jeuxCamp2 < 0 || $this->jeuxCamp2 > self::JEUX_MAX) {
            $erreurs[] = 'erreur.set_jeux';
        }
        if ($this->jeuxCamp1 === $this->jeuxCamp2) {
            $erreurs[] = 'erreur.set_egalite';
        }

        return $erreurs;
    }

    public function getCampGagnant(): int {
        return $this->jeuxCamp1 > $this->jeuxCamp2 ? 1 : 2;
    }

    public function getNumero(): int {
        return $this->numero;
    }

    public function getJeuxCamp1(): int {
        return $this->jeuxCamp1;
    }

    public function getJeuxCamp2(): int {
        return $this->jeuxCamp2;
    }
}
