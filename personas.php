<?php
$pagina = 'equipe';
$titulo = 'Equipe';
$descricao = 'Conheça os cinco integrantes da CAPELA: papéis, perfis, habilidades, responsabilidades e ferramentas de cada um.';
$equipe = require __DIR__ . '/includes/dados_equipe.php';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <header class="page-hero center">
        <span class="eyebrow">Equipe</span>
        <h1 class="page-title">Nossa Equipe</h1>
        <p class="lead">Conheça os engenheiros por trás da Capela</p>
    </header>

    <div class="persona-grid section-tight">
        <?php foreach ($equipe as $p): ?>
            <article class="glass-card persona-card" id="<?= e($p['id']) ?>">
                <div class="persona-aside">
                    <?= avatar($p, 'persona-photo') ?>
                </div>
                <div class="persona-info">
                    <h2><?= e($p['nome']) ?></h2>
                    <span class="role"><?= e($p['papel']) ?></span>
                    <p><?= e($p['perfil']) ?></p>

                    <h3 class="section-title">Habilidades</h3>
                    <ul class="tags">
                        <?php foreach ($p['habilidades'] as $h): ?><li class="tag"><?= e($h) ?></li><?php endforeach; ?>
                    </ul>

                    <h3 class="section-title">Responsabilidades no Projeto</h3>
                    <ul class="lista-simples">
                        <?php foreach ($p['responsabilidades'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?>
                    </ul>

                    <h3 class="section-title">Ferramentas e Tecnologias</h3>
                    <ul class="tags">
                        <?php foreach ($p['ferramentas'] as $f): ?><li class="tag"><?= e($f) ?></li><?php endforeach; ?>
                    </ul>

                    <p class="persona-links"><a class="link-arrow" href="swot.php#integrante-<?= e($p['id']) ?>">Ver análise SWOT e soft skills →</a></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
