<?php
$pagina = 'inicio';
$titulo = 'Início';
$descricao = 'CAPELA: startup acadêmica de Engenharia da Computação do IFSP Câmpus Guarulhos. Consultoria, capacitação e formação de professores da rede estadual em programação.';
$equipe = require __DIR__ . '/includes/dados_equipe.php';
require __DIR__ . '/includes/header.php';
?>

<section class="hero" id="inicio">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-text-block glass-card">
                <img src="img/logo-capela-sm.png" alt="Logotipo da CAPELA" class="hero-logo" width="130" height="130">
                <h1>CAPELA</h1>
                <p class="hero-sub">Engenharia da Computação | Consultoria &amp; Ensino</p>
            </div>

            <div class="hero-image-block">
                <img src="img/equipe.png" alt="Equipe CAPELA no IFSP Câmpus Guarulhos">
            </div>
        </div>
    </div>
</section>

<section class="section" id="identidade">
    <div class="container">
        <div class="section-head">
            <h2>Nossa Identidade</h2>
        </div>
        <div class="grid-3">
            <div class="glass-card mvv-item">
                <h3>Missão</h3>
                <p>Capacitar indivíduos e apoiar organizações por meio de consultoria técnica e educação em Engenharia da Computação, democratizando o acesso ao conhecimento tecnológico.</p>
            </div>
            <div class="glass-card mvv-item">
                <h3>Visão</h3>
                <p>Ser a startup acadêmica de referência no IFSP Guarulhos, reconhecida pela excelência na transferência de conhecimento e impacto social sustentável.</p>
            </div>
            <div class="glass-card mvv-item">
                <h3>Valores</h3>
                <p>Inovação educacional, Excelência Técnica, Responsabilidade Social, Ética Profissional e Colaboração.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="servicos">
    <div class="container">
        <div class="section-head">
            <h2>Ações de Extensão</h2>
        </div>
        <div class="grid-4">
            <a href="sobre.php#consultoria" class="glass-card action-card">
                <span class="action-icon" aria-hidden="true">🤝</span>
                <h3>Consultoria</h3>
                <p>Orientação estratégica para otimização de processos e infraestrutura tecnológica.</p>
            </a>
            <a href="sobre.php#capacitacao" class="glass-card action-card">
                <span class="action-icon" aria-hidden="true">📚</span>
                <h3>Capacitação</h3>
                <p>Treinamentos técnicos especializados para o desenvolvimento de novas competências.</p>
            </a>
            <a href="sobre.php#prestacao-servico" class="glass-card action-card">
                <span class="action-icon" aria-hidden="true">⚙️</span>
                <h3>Prestação de Serviço</h3>
                <p>Execução técnica de soluções em software e hardware para demandas reais.</p>
            </a>
            <a href="sobre.php#projetos-engenharia" class="glass-card action-card">
                <span class="action-icon" aria-hidden="true">🏗️</span>
                <h3>Projetos de Engenharia</h3>
                <p>Arquitetura e desenvolvimento de sistemas complexos sob demanda.</p>
            </a>
        </div>
    </div>
</section>

<section class="section" id="equipe">
    <div class="container">
        <div class="section-head">
            <h2>Nossa Equipe</h2>
        </div>
        <div class="team-grid">
            <?php foreach ($equipe as $m): ?>
                <div class="glass-card member-card">
                    <?= avatar($m, 'member-photo') ?>
                    <h3><?= e($m['curto']) ?></h3>
                    <p class="text-muted"><small><?= e($m['papel']) ?></small></p>
                    <a href="personas.php#<?= e($m['id']) ?>" class="btn btn-primary btn-sm">Ver Detalhes<span class="sr-only"> de <?= e($m['nome']) ?></span></a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="onde-estamos">
    <div class="container container-narrow">
        <div class="glass-card location-card">
            <h2>Onde Estamos</h2>
            <p>IFSP Câmpus Guarulhos</p>
            <p>Av. Salgado Filho, 3501 - Vila Rio de Janeiro, Guarulhos - SP, 07115-000</p>
            <p class="location-link">
                <a class="link-arrow" href="https://www.google.com/maps/dir/?api=1&amp;destination=IFSP+C%C3%A2mpus+Guarulhos%2C+Av.+Salgado+Filho%2C+3501%2C+Guarulhos+-+SP" target="_blank" rel="noopener">Abrir rota no Google Maps ↗<span class="sr-only"> (abre em nova aba)</span></a>
            </p>
            <div class="map-embed">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3991.8652775945134!2d-46.53522242435576!3d-23.440381939936447!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94cef51fbe5f8681%3A0x1f8cf929993dc97!2sInstituto%20Federal%20de%20Educa%C3%A7%C3%A3o%2C%20Ci%C3%AAncia%20e%20Tecnologia%20de%20S%C3%A3o%20Paulo%20IFSP%20Guarulhos!5e0!3m2!1spt-BR!2sbr!4v1776656075251!5m2!1spt-BR!2sbr"
                    title="Mapa do IFSP Câmpus Guarulhos"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
