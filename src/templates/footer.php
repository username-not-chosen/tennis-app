    <footer class="site-footer">
        <div class="container site-footer__inner">
            <p class="site-footer__school"><?= htmlspecialchars($traductions[$langue]['footer.ecole']) ?> <a href="https://heig-vd.ch" target="_blank" rel="noopener">HEIG-VD</a>.</p>
            <p class="site-footer__copy">© <?= date('Y') ?> SetPoint</p>
            <?php require __DIR__ . '/lang-switch.php'; ?>
        </div>
    </footer>
    </body>

    </html>
