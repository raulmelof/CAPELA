<?php
/** Rodapé compartilhado: fecha o <main> aberto em includes/header.php. */
?>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="index.php" class="brand" aria-label="CAPELA, página inicial">
                    <img src="img/logo-capela-sm.png" alt="Logotipo da CAPELA" width="44" height="44">
                    <span>CAPELA</span>
                </a>
                <p class="footer-slogan">Engenharia da Computação a serviço de quem ensina.</p>
            </div>

            <nav class="footer-nav" aria-label="Navegação do rodapé">
                <h2 class="footer-title">Navegação</h2>
                <ul>
                    <?php foreach (MENU_PRINCIPAL as [$rotulo, $arquivo]): ?>
                        <li><a href="<?= e($arquivo) ?>"><?= e($rotulo) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="footer-info">
                <h2 class="footer-title">Projeto de Extensão</h2>
                <p>Projeto de Extensão · Engenharia da Computação · IFSP Câmpus Guarulhos</p>
                <p>E-mail: <a href="mailto:<?= e(EMAIL_GRUPO) ?>"><?= e(EMAIL_GRUPO) ?></a></p>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>© 2026 CAPELA</p>
        </div>
    </footer>

    <script src="js/main.js?v=<?= ASSET_VERSAO ?>" defer></script>
</body>

</html>
