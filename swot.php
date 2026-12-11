<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'swot';
$titulo = 'Planejamento & SWOT';
$descricao = 'Análise SWOT da startup acadêmica CAPELA e de cada integrante: forças, fraquezas, oportunidades, ameaças e autoavaliação de soft skills.';
$equipe = require __DIR__ . '/includes/dados_equipe.php';

/** Quadrantes da matriz SWOT: chave => [título, pergunta norteadora]. */
const QUADRANTES_SWOT = [
    'forcas'        => ['Forças', 'Quais são as principais competências da equipe?'],
    'fraquezas'     => ['Fraquezas', 'Quais são as limitações da equipe neste momento?'],
    'oportunidades' => ['Oportunidades', 'Quais fatores externos podem ajudar a startup?'],
    'ameacas'       => ['Ameaças', 'Quais fatores externos podem dificultar o projeto?'],
];

/** SWOT da startup (resumo fiel da análise feita pela equipe). */
$swotStartup = [
    'forcas' => [
        'Domínio amplo do ciclo técnico: software, hardware, eletrônica, análise de dados e computação em nuvem.',
        'Vivências corporativas maduras e diversas: mercado financeiro, infraestrutura B2B, arquitetura de redes e práticas ágeis.',
        'Alta capacidade de arquitetar soluções do zero, integrar sistemas com microcontroladores e diagnosticar gargalos de processamento.',
    ],
    'fraquezas' => [
        'Dificuldade na criação de interfaces visuais e da identidade gráfica dos materiais educacionais.',
        'Desafio de adaptar o rigor técnico e os jargões corporativos para uma linguagem didática, simples e acessível.',
        'Contraste entre o instinto de centralizar a execução de sistemas inteiros e a dependência do grupo para tomar a iniciativa em tarefas menores.',
        'Costume de desenvolver do zero, o que dificulta a manutenção de sistemas prontos de terceiros.',
    ],
    'oportunidades' => [
        'Aplicar governança e ferramentas do mercado (DevOps, Azure e Databricks) para profissionalizar as entregas de extensão.',
        'Usar os roteiros de consultoria para que os integrantes ensinem suas especialidades uns aos outros.',
        'Participar de projetos reais de ponta a ponta (SDLC), ganhando networking e autonomia de gestão.',
    ],
    'ameacas' => [
        'O engajamento dos integrantes em seus empregos pode gerar gargalos de disponibilidade e atrasar as sprints.',
        'Limitações financeiras ou estruturais das instituições atendidas podem inviabilizar as soluções ideais.',
        'A velocidade das atualizações em software, nuvem e dados exige revisar os materiais de formação constantemente.',
    ],
];

/** Média das notas de soft skills de um integrante (0 a 10). */
function media_soft_skills(array $membro): float
{
    $notas = array_map(function ($item) {
        return (int) $item[0];
    }, $membro['soft_skills']);
    return $notas ? array_sum($notas) / count($notas) : 0.0;
}

function formatar_nota(float $valor): string
{
    return number_format($valor, 1, ',', '');
}

$somaMedias = 0.0;
foreach ($equipe as $m) {
    $somaMedias += media_soft_skills($m);
}
$mediaEquipe = $equipe ? $somaMedias / count($equipe) : 0.0;

/** Matriz SWOT 2x2 (usada para a startup e para cada integrante). */
function matriz_swot(array $swot, string $nivelTitulo, string $prefixoId): void
{
    echo '<div class="swot-matriz">';
    foreach (QUADRANTES_SWOT as $chave => $info) {
        list($tituloQ, $pergunta) = $info;
        $idTitulo = $prefixoId . '-' . $chave;
        echo '<section class="swot-quadrante swot-' . e($chave) . '" aria-labelledby="' . e($idTitulo) . '">';
        echo '<' . $nivelTitulo . ' id="' . e($idTitulo) . '">' . e($tituloQ) . '</' . $nivelTitulo . '>';
        echo '<p class="swot-pergunta">' . e($pergunta) . '</p>';
        echo '<ul>';
        foreach ($swot[$chave] ?? [] as $item) {
            echo '<li>' . e($item) . '</li>';
        }
        echo '</ul></section>';
    }
    echo '</div>';
}

require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <header class="page-hero center">
        <span class="eyebrow">Planejamento</span>
        <h1 class="page-title">Planejamento &amp; SWOT</h1>
        <p class="lead">Como a CAPELA enxerga as próprias forças e limitações e o cenário em que atua, como startup e como pessoas. A análise orienta a divisão de tarefas e o que cada um quer desenvolver durante o projeto.</p>
    </header>

    <div class="abas" role="tablist" aria-label="Análise SWOT">
        <button type="button" class="aba" role="tab" id="aba-startup" aria-controls="painel-startup" aria-selected="true" data-hash="startup">Startup CAPELA</button>
        <button type="button" class="aba" role="tab" id="aba-integrantes" aria-controls="painel-integrantes" aria-selected="false" tabindex="-1" data-hash="integrantes">Integrantes da Equipe</button>
    </div>

    <!-- ===================== Aba 1: startup ===================== -->
    <section class="painel-aba section-tight" role="tabpanel" id="painel-startup" aria-labelledby="aba-startup" tabindex="0">
        <h2 class="sr-only">SWOT da startup CAPELA</h2>
        <p class="swot-eixos text-muted">Na linha de cima, fatores internos (forças e fraquezas); na de baixo, fatores externos (oportunidades e ameaças).</p>
        <?php matriz_swot($swotStartup, 'h3', 'startup'); ?>
    </section>

    <!-- ===================== Aba 2: integrantes ===================== -->
    <section class="painel-aba section-tight" role="tabpanel" id="painel-integrantes" aria-labelledby="aba-integrantes" tabindex="0">
        <h2 class="sr-only">SWOT e soft skills de cada integrante</h2>

        <div class="glass-panel resumo-equipe">
            <p>Cada integrante preencheu uma análise individual e uma autoavaliação de 10 soft skills, com notas de 0 a 10 e ações para melhorar ou manter cada uma. As médias abaixo são calculadas a partir dessas notas.</p>
            <p class="media-equipe">Média da equipe: <strong><?= e(formatar_nota($mediaEquipe)) ?></strong> <span class="text-muted">de 10</span></p>
            <nav aria-label="Ir para um integrante">
                <ul class="integrantes-atalhos">
                    <?php foreach ($equipe as $m): ?>
                        <li>
                            <a href="#integrante-<?= e($m['id']) ?>">
                                <?= avatar($m, 'atalho-avatar') ?>
                                <span><?= e($m['curto']) ?></span>
                                <span class="atalho-media"><?= e(formatar_nota(media_soft_skills($m))) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>

        <?php foreach ($equipe as $m): ?>
            <?php $media = media_soft_skills($m); ?>
            <article class="glass-panel membro-swot" id="integrante-<?= e($m['id']) ?>" aria-labelledby="nome-<?= e($m['id']) ?>">
                <header class="membro-cabecalho">
                    <?= avatar($m, 'membro-avatar') ?>
                    <div>
                        <h3 id="nome-<?= e($m['id']) ?>"><?= e($m['nome']) ?></h3>
                        <p class="role"><?= e($m['papel']) ?></p>
                    </div>
                    <p class="membro-media" aria-label="Média das soft skills: <?= e(formatar_nota($media)) ?> de 10">
                        <strong><?= e(formatar_nota($media)) ?></strong>
                        <span>média das soft skills</span>
                    </p>
                </header>

                <p class="membro-perfil"><?= e($m['perfil']) ?></p>

                <div class="membro-blocos">
                    <div>
                        <h4 class="section-title">Responsabilidades</h4>
                        <ul class="lista-simples">
                            <?php foreach ($m['responsabilidades'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                    <div>
                        <h4 class="section-title">Ferramentas</h4>
                        <ul class="tags">
                            <?php foreach ($m['ferramentas'] as $f): ?><li class="tag"><?= e($f) ?></li><?php endforeach; ?>
                        </ul>
                        <h4 class="section-title">Competências</h4>
                        <ul class="tags">
                            <?php foreach ($m['competencias'] as $c): ?><li class="tag"><?= e($c) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <h4 class="section-title">SWOT individual</h4>
                <?php matriz_swot($m['swot'], 'h5', 'swot-' . $m['id']); ?>

                <h4 class="section-title">Soft skills (autoavaliação)</h4>
                <ul class="soft-skills">
                    <?php foreach ($m['soft_skills'] as $nome => $dados): ?>
                        <?php $nota = max(0, min(10, (int) $dados[0])); ?>
                        <li class="soft-skill">
                            <div class="soft-skill-topo">
                                <span class="soft-skill-nome"><?= e($nome) ?></span>
                                <span class="soft-skill-nota"><?= $nota ?><span class="text-muted">/10</span></span>
                            </div>
                            <div class="barra" role="img" aria-label="<?= e($nome) ?>: nota <?= $nota ?> de 10">
                                <span class="barra-preenchida nota-<?= $nota ?>"></span>
                            </div>
                            <ul class="soft-skill-acoes" aria-label="Ações para melhorar ou manter">
                                <?php foreach ($dados[1] as $acao): ?><li><?= e($acao) ?></li><?php endforeach; ?>
                            </ul>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="membro-links"><a class="link-arrow" href="personas.php#<?= e($m['id']) ?>">Perfil completo de <?= e($m['curto']) ?> →</a></p>
            </article>
        <?php endforeach; ?>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
