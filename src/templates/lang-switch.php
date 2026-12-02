<form class="lang-switch" method="post" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
    <button type="submit" name="langue" value="fr" <?= $langue === 'fr' ? 'class="is-active"' : '' ?>>FR</button>
    <span>/</span>
    <button type="submit" name="langue" value="en" <?= $langue === 'en' ? 'class="is-active"' : '' ?>>EN</button>
</form>
