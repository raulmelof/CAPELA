<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'demandante';
$titulo = 'Nosso demandante: Unidade Regional de Ensino Guarulhos Sul';
$descricao = 'A Unidade Regional de Ensino Guarulhos Sul (SEDUC-SP) é a parceira da CAPELA na formação continuada de professores de Tecnologia e Inovação e de Programação.';

const DEMANDANTE_SITE = 'https://www.educacao.sp.gov.br/ureguarulhossul/';
const DEMANDANTE_ENDERECO = 'Avenida Emílio Ribas, 940, Gopoúva, Guarulhos – SP, CEP 07020-010';

// Logotipo do demandante: img/demandante.jpg (ou .png/.webp). Aparece inteiro, sobre fundo branco.
$imagemDemandante = '';
foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
    if (is_file(__DIR__ . '/img/demandante.' . $ext)) {
        $imagemDemandante = 'img/demandante.' . $ext;
        break;
    }
}

$enderecoMapa = rawurlencode('Avenida Emílio Ribas, 940, Gopoúva, Guarulhos - SP, 07020-010');

require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <header class="page-hero demandante-hero">
        <div>
            <span class="eyebrow">Nosso demandante</span>
            <h1 class="page-title">Unidade Regional de Ensino Guarulhos Sul</h1>
            <p class="lead">Órgão regional da Secretaria da Educação do Estado de São Paulo (SEDUC-SP) que acompanha e apoia as escolas estaduais da sua área de atuação. É a parceira da CAPELA na formação continuada de professores de Tecnologia e Inovação e de Programação.</p>
            <div class="btn-row">
                <a class="btn btn-primary" href="<?= e(DEMANDANTE_SITE) ?>" target="_blank" rel="noopener">Site oficial ↗<span class="sr-only"> (abre em nova aba)</span></a>
                <a class="btn btn-ghost" href="acoes.php">Ver a parceria em ação</a>
            </div>
        </div>
        <figure class="demandante-imagem demandante-logo">
            <?php if ($imagemDemandante !== ''): ?>
                <img src="<?= e($imagemDemandante) ?>" alt="Logotipo da Unidade Regional de Ensino Guarulhos Sul">
            <?php else: ?>
                <div class="imagem-pendente"><?= preencher('imagem institucional, sem alunos') ?></div>
            <?php endif; ?>
        </figure>
    </header>

    <div class="stack section-tight">
        <section class="glass-panel prose" aria-labelledby="h-quem">
            <h2 class="panel-title" id="h-quem">Quem é</h2>
            <p>As Unidades Regionais de Ensino (URE) são o novo nome das antigas Diretorias de Ensino da rede estadual paulista. Cada uma representa a Secretaria da Educação numa região do estado.</p>
            <p>A Unidade Regional de Ensino Guarulhos Sul implementa, acompanha e coordena as políticas educacionais da SEDUC-SP no âmbito regional. Ela orienta e apoia as escolas nas áreas pedagógica, administrativa, tecnológica e de gestão, por meio de assistência técnica, formação de profissionais, análise de dados, visitas e acompanhamento de resultados.</p>
            <p>Segundo o site oficial, sua área de atuação reúne 84 escolas estaduais e 123 escolas particulares ativas.</p>
        </section>

        <section class="glass-panel" aria-labelledby="h-demanda">
            <h2 class="panel-title" id="h-demanda">A demanda identificada</h2>
            <p class="panel-intro text-muted">O que levou a regional a buscar apoio para os professores da rede:</p>
            <ul class="lista-check">
                <li>Os componentes <strong>Tecnologia e Inovação</strong> (6º ao 9º ano) e <strong>Programação</strong> (Ensino Médio) usam a plataforma Start by Alura.</li>
                <li>Muitos professores que assumiram essas aulas vieram de outras áreas e não tiveram formação em tecnologia.</li>
                <li>As aulas envolvem programação em blocos, Python, JavaScript, HTML e CSS, conteúdos novos para boa parte de quem ensina.</li>
                <li>O escopo-sequência é atualizado com frequência, o que exige revisar os materiais de apoio também com frequência.</li>
                <li>Os professores precisam de apoio próximo e contínuo: material em linguagem acessível, atividades resolvidas e um canal para tirar dúvidas.</li>
            </ul>
        </section>

        <section class="glass-panel prose" aria-labelledby="h-ligacao">
            <h2 class="panel-title" id="h-ligacao">Nossa ligação</h2>
            <p>A parceria começou em <strong>1º de outubro de 2025</strong>, quando a equipe da CAPELA conduziu uma formação de 8 horas para professores durante a Expotech, no CIEBP (Centro de Inovação da Educação Básica Paulista), com p5.js e Google Colab.</p>
            <p>Em 2026, a parceria foi retomada pela <strong>curricularização da extensão</strong> no curso de Engenharia da Computação do IFSP Câmpus Guarulhos e virou um projeto de formação continuada até julho de 2027.</p>
            <p><a class="link-arrow" href="acoes.php">Veja as ações e a linha do tempo →</a></p>
        </section>

        <section aria-labelledby="h-juntos">
            <div class="section-head">
                <h2 id="h-juntos">Como trabalhamos juntos</h2>
                <p>Combinados definidos com o demandante para o projeto de 2026–2027.</p>
            </div>
            <div class="grid-4 combinados">
                <article class="glass-card">
                    <h3>Reuniões de acompanhamento</h3>
                    <p>Reuniões mensais, no ritmo das sprints, e encontros presenciais a cada bimestre para revisar as entregas.</p>
                </article>
                <article class="glass-card">
                    <h3>Plantões quinzenais</h3>
                    <p>Sugestão do demandante: um horário fixo, a cada 15 dias, para tirar dúvidas dos professores (previsto para 2027).</p>
                </article>
                <article class="glass-card">
                    <h3>Visitas a escolas</h3>
                    <p>Visitas previstas a escolas da regional com perfis diferentes, para conhecer realidades distintas e ajustar os materiais.</p>
                </article>
                <article class="glass-card">
                    <h3>Termo de adesão</h3>
                    <p>Formaliza a parceria: participação acadêmica, não remunerada e colaborativa, com divulgação sem imagem de alunos.</p>
                </article>
            </div>
        </section>

        <section class="glass-panel" aria-labelledby="h-local">
            <h2 class="panel-title" id="h-local">Localização</h2>
            <div class="local-info">
                <p><strong>Unidade Regional de Ensino Guarulhos Sul</strong><br><?= e(DEMANDANTE_ENDERECO) ?></p>
                <p class="text-muted">Atendimento ao público: segunda a sexta, das 8h às 17h (confira no site oficial antes de ir).</p>
                <p class="location-link">
                    <a class="link-arrow" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= $enderecoMapa ?>" target="_blank" rel="noopener">Abrir rota no Google Maps ↗<span class="sr-only"> (abre em nova aba)</span></a>
                </p>
            </div>
            <div class="map-embed">
                <iframe
                    src="https://www.google.com/maps?q=<?= $enderecoMapa ?>&amp;output=embed"
                    title="Mapa da Unidade Regional de Ensino Guarulhos Sul"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </section>

        <section aria-labelledby="h-continue">
            <div class="section-head">
                <h2 id="h-continue">Continue conhecendo a CAPELA</h2>
            </div>
            <div class="grid-4">
                <a class="glass-card card-continue" href="acoes.php">
                    <h3>Ações</h3>
                    <p>A formação continuada de 2026–2027 e a formação na Expotech.</p>
                    <span class="link-arrow">Ver ações →</span>
                </a>
                <a class="glass-card card-continue" href="materiais.php">
                    <h3>Materiais</h3>
                    <p>Guias de apoio do 1º e 2º bimestre, do 6º ano à 3ª série.</p>
                    <span class="link-arrow">Ver materiais →</span>
                </a>
                <a class="glass-card card-continue" href="sobre.php">
                    <h3>Quem Somos</h3>
                    <p>A história da startup acadêmica e o que fazemos.</p>
                    <span class="link-arrow">Conhecer →</span>
                </a>
                <a class="glass-card card-continue" href="contato.php">
                    <h3>Contato</h3>
                    <p>Dúvidas, sugestões ou interesse em participar.</p>
                    <span class="link-arrow">Falar com a gente →</span>
                </a>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
