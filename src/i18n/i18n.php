<?php

require_once __DIR__ . '/traductions.php';

const LANGUE_PAR_DEFAUT = 'fr';
const LANGUE_COOKIE_NOM = 'langue';
const LANGUE_COOKIE_DUREE = 60 * 60 * 24 * 30;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['langue'])) {
    $langue = $_POST['langue'];

    if (array_key_exists($langue, $traductions)) {
        setcookie(LANGUE_COOKIE_NOM, $langue, time() + LANGUE_COOKIE_DUREE, '/');
    }

    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

$langue = LANGUE_PAR_DEFAUT;

if (isset($_COOKIE[LANGUE_COOKIE_NOM]) && array_key_exists($_COOKIE[LANGUE_COOKIE_NOM], $traductions)) {
    $langue = $_COOKIE[LANGUE_COOKIE_NOM];
}
