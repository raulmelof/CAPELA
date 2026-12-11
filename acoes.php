<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/materiais.php';

$pagina = 'acoes';
$titulo = 'Ações de extensão';
$descricao = 'Ações de extensão da CAPELA com a Unidade Regional de Ensino Guarulhos Sul: formação continuada de professores de Programação (2026–2027) e formação na Expotech (2025).';

/**
 * Linha do tempo da formação continuada.
 * status: 'concluido', 'andamento' ou 'previsto'. Atualize aqui a cada sprint.
 */
$linhaDoTempo = [
    [
        'periodo' => '01/10/2025',
        'titulo'  => 'Formação de professores na Expotech',
        'texto'   => 'Formação de 8 horas para 10 professores, no CIEBP, com p5.js e Google Colab. É a origem da parceria.',
        'status'  => 'concluido',
    ],
    [
        'periodo' => 'Fev.–mar./2026',
        'titulo'  => 'Criação da startup acadêmica CAPELA',
        'texto'   => 'Formação da equipe de cinco integrantes, definição de papéis e adoção do Scrum adaptado, com sprints mensais.',
        'status'  => 'concluido',
    ],
    [
        'periodo' => '1º sem./2026',
        'titulo'  => 'Primeiras sprints: site e plano do projeto',
        'texto'   => 'Publicação do site da CAPELA e elaboração do plano do projeto de extensão.',
        'status'  => 'concluido',
    ],
    [
        'periodo' => '1º sem./2026',
        'titulo'  => 'Reunião de alinhamento e termo de adesão',
        'texto'   => 'Definição do escopo com o demandante e formalização da parceria: caráter acadêmico, não remunerado e colaborativo, com divulgação sem imagem de alunos.',
        'status'  => 'concluido',
    ],
    [
        'periodo' => '2º sem./2026',
        'titulo'  => 'Guias de apoio do 1º e 2º bimestre',
        'texto'   => 'Guias para as sete séries, com atividades resolvidas, plano de aula e roteiro de videoaula, publicados na página de Materiais. A revisão com o demandante e com professores da rede fecha esta etapa.',
        'status'  => 'andamento',
    ],
    [
        'periodo' => '2027',
        'titulo'  => 'Videoaulas do 1º e 2º bimestre',
        'texto'   => 'Gravação e publicação das videoaulas a partir dos roteiros prontos.',
        'status'  => 'previsto',
    ],
    [
        'periodo' => '2027',
        'titulo'  => 'Guias do 3º e 4º bimestre',
        'texto'   => 'Produção dos guias restantes, no mesmo formato.',
        'status'  => 'previsto',
    ],
    [
        'periodo' => '2027',
        'titulo'  => 'Portal, plantões e encontros',
        'texto'   => 'Portal com videoaulas e fórum, plantões quinzenais de dúvidas, encontros presenciais bimestrais, visitas a escolas e apresentação à rede de professores da regional.',
        'status'  => 'previsto',
    ],
    [
        'periodo' => 'Jul./2027',
        'titulo'  => 'Entrega final',
        'texto'   => 'Entrega do conjunto de materiais e encerramento do projeto.',
        'status'  => 'previsto',
    ],
];

const ROTULOS_STATUS = [
    'concluido' => 'Concluído',
    'andamento' => 'Em andamento',
    'previsto'  => 'Previsto',
];

$stats = materiais_estatisticas();
$guias = materiais_todos();

// Fotos da formação na Expotech (só professores e equipe, sem alunos), em img/expotech/.
// Descrição de cada foto para o texto alternativo; arquivos novos usam a descrição genérica.
const FOTOS_EXPOTECH = [
    'expotech-1.jpg' => ['Equipe da CAPELA e professores participantes reunidos para uma foto de grupo na sala da formação', ''],
    'expotech-2.jpg' => ['Professores nos computadores durante a formação, com integrantes da CAPELA acompanhando a atividade', ''],
    'expotech-3.jpg' => ['Integrantes da CAPELA conversando com participantes da formação', 'foto-esquerda'],
    'expotech-4.jpg' => ['Tela com o slide “Tecnologia e Inovação” apresentado na formação, com os logotipos do IFSP e da Secretaria da Educação', ''],
    'expotech-5.jpg' => ['Selfie da equipe da CAPELA com os professores participantes da formação', ''],
];
$fotosExpotech = array_values(array_filter(
    glob(__DIR__ . '/img/expotech/*') ?: [],
    function ($arquivo) {
        return is_file($arquivo) && preg_match('/\.(jpe?g|png|webp)$/i', $arquivo);
    }
));
sort($fotosExpotech);
$fotosExpotech = array_slice($fotosExpotech, 0, 5);

require __DIR__ . '/includes/header.php';
?>

<div class="container">

    <!-- ===================== Ação A: formação continuada (mais recente) ===================== -->
    <section class="acao" id="formacao-continuada" aria-labelledby="h-formacao">
        <header class="page-hero acao-hero">
            <span class="eyebrow">Ações de extensão · 2026–2027</span>
            <p><span class="status status-andamento">Em andamento</span></p>
            <h1 class="page-title" id="h-formacao">Formação continuada de professores de Programação</h1>
            <p class="lead">Em parceria com a <strong>Unidade Regional de Ensino Guarulhos Sul</strong> (SEDUC-SP), a CAPELA produz materiais de apoio, videoaulas e momentos de acompanhamento para professores que ensinam Tecnologia e Inovação (6º ao 9º ano) e Programação (Ensino Médio) com a plataforma Start by Alura. O projeto vai de 2026 a julho de 2027.</p>

            <dl class="indicadores" aria-label="Indicadores do material produzido">
                <div class="indicador glass-card">
                    <dt>séries atendidas</dt>
                    <dd><?= (int) $stats['series'] ?></dd>
                </div>
                <div class="indicador glass-card">
                    <dt>guias de apoio</dt>
                    <dd><?= (int) $stats['guias'] ?></dd>
                </div>
                <div class="indicador glass-card">
                    <dt>atividades resolvidas</dt>
                    <dd><?= (int) $stats['atividades'] ?></dd>
                </div>
                <div class="indicador glass-card">
                    <dt>roteiros de videoaula</dt>
                    <dd><?= (int) $stats['roteiros'] ?></dd>
                </div>
            </dl>
            <p class="indicadores-nota text-muted">Números calculados a partir dos guias publicados na página de <a href="materiais.php">Materiais</a>.</p>

            <nav class="acao-atalhos" aria-label="Nesta página">
                <a class="chip" href="#o-problema">O problema</a>
                <a class="chip" href="#como-trabalhamos">Como trabalhamos</a>
                <a class="chip" href="#linha-do-tempo">Linha do tempo</a>
                <a class="chip" href="#material-produzido">Material produzido</a>
                <a class="chip" href="#proximos-passos">Próximos passos</a>
                <a class="chip" href="#expotech">Expotech 2025</a>
            </nav>
        </header>

        <section class="section-tight" id="o-problema" aria-labelledby="h-problema">
            <div class="glass-panel prose">
                <h2 class="panel-title" id="h-problema">O problema</h2>
                <p>Na rede estadual paulista, os componentes <strong>Tecnologia e Inovação</strong> (6º ao 9º ano do Ensino Fundamental) e <strong>Programação</strong> (Ensino Médio) usam a plataforma Start by Alura, com atividades de programação em blocos, JavaScript e Python.</p>
                <p>Muitos dos professores que assumiram essas aulas vieram de outras áreas e não tiveram formação em tecnologia. O desafio é preparar e conduzir aulas sobre conteúdos que nem sempre fizeram parte da formação de quem ensina.</p>
                <p>A formação continuada responde a isso com material em linguagem acessível, atividades resolvidas passo a passo e, a partir de 2027, videoaulas e canais para tirar dúvidas.</p>
            </div>
        </section>

        <section class="section-tight" id="como-trabalhamos" aria-labelledby="h-como">
            <div class="section-head">
                <h2 id="h-como">Como trabalhamos</h2>
                <p>Um método de equipe ágil aplicado a um projeto de extensão.</p>
            </div>
            <ol class="metodo-passos grid-4">
                <li class="glass-card">
                    <h3>Scrum adaptado</h3>
                    <p>Sprints mensais, com papéis definidos (Scrum Master e suplente) e revisão das entregas ao fim de cada ciclo.</p>
                </li>
                <li class="glass-card">
                    <h3>Reuniões com o demandante</h3>
                    <p>Escopo e prioridades alinhados com a Unidade Regional de Ensino Guarulhos Sul, que acompanha as entregas.</p>
                </li>
                <li class="glass-card">
                    <h3>Produção por série e bimestre</h3>
                    <p>Cada guia cobre uma série e um bimestre: conceitos, atividades resolvidas, plano de aula e roteiro de videoaula.</p>
                </li>
                <li class="glass-card">
                    <h3>Validação com professores</h3>
                    <p>Os materiais serão apresentados a professores da rede nos plantões, encontros e visitas a escolas, e ajustados a partir do retorno deles.</p>
                </li>
            </ol>
        </section>

        <section class="section-tight" id="linha-do-tempo" aria-labelledby="h-linha">
            <div class="section-head">
                <h2 id="h-linha">Linha do tempo</h2>
                <p>Do primeiro contato, em 2025, à entrega final, em julho de 2027.</p>
            </div>
            <ol class="timeline">
                <?php foreach ($linhaDoTempo as $marco): ?>
                    <?php $st = isset(ROTULOS_STATUS[$marco['status']]) ? $marco['status'] : 'previsto'; ?>
                    <li class="timeline-item is-<?= e($st) ?>">
                        <div class="timeline-cabecalho">
                            <span class="timeline-periodo"><?= e($marco['periodo']) ?></span>
                            <span class="status status-<?= e($st) ?>"><?= e(ROTULOS_STATUS[$st]) ?></span>
                        </div>
                        <h3><?= e($marco['titulo']) ?></h3>
                        <p><?= e($marco['texto']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>

        <section class="section-tight" id="material-produzido" aria-labelledby="h-material">
            <div class="section-head">
                <h2 id="h-material">Material produzido</h2>
                <p>Guias do 1º e 2º bimestre para cada série. Todos podem ser impressos ou salvos em PDF.</p>
            </div>
            <div class="grid-3">
                <?php foreach (MATERIAIS_SERIES as $chave => $s): ?>
                    <article class="glass-card serie-card">
                        <h3><?= e($s['nome']) ?></h3>
                        <p class="text-muted"><?= e($s['componente']) ?> · <?= e($s['ambiente']) ?></p>
                        <ul class="serie-links">
                            <?php foreach (MATERIAIS_BIMESTRES_PRONTOS as $b): ?>
                                <?php $g = $guias[(string) $chave][$b] ?? null; ?>
                                <?php if ($g): ?>
                                    <li>
                                        <a href="<?= e(materiais_url((string) $chave, $b)) ?>">
                                            <span class="serie-bim"><?= $b ?>º bimestre</span>
                                            <?= e($g['titulo']) ?>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="section-cta"><a class="btn btn-ghost" href="materiais.php">Ver todos os materiais</a></p>
        </section>

        <section class="section-tight" id="proximos-passos" aria-labelledby="h-proximos">
            <div class="glass-panel">
                <h2 class="panel-title" id="h-proximos">Próximos passos (2027)</h2>
                <ul class="lista-check">
                    <li>Gravar e publicar as videoaulas do 1º e 2º bimestre, a partir dos roteiros prontos.</li>
                    <li>Produzir os guias do 3º e 4º bimestre.</li>
                    <li>Colocar no ar o portal com as videoaulas e um fórum para dúvidas.</li>
                    <li>Realizar plantões quinzenais de dúvidas, sugestão do demandante.</li>
                    <li>Fazer encontros presenciais bimestrais e visitar escolas com perfis diferentes.</li>
                    <li>Apresentar o projeto à rede de professores da regional, em data a ser agendada pelo demandante.</li>
                    <li>Entregar o conjunto final de materiais em julho de 2027.</li>
                </ul>
            </div>
        </section>
    </section>

    <hr class="acao-divisor">

    <!-- ===================== Ação B: Expotech 2025 (concluída) ===================== -->
    <section class="acao section-tight" id="expotech" aria-labelledby="h-expotech">
        <header class="acao-hero">
            <span class="eyebrow">Ação de extensão · 2025</span>
            <p><span class="status status-concluido">Concluída</span></p>
            <h2 class="page-title acao-titulo" id="h-expotech">Formação de professores na Expotech · 01/10/2025</h2>

            <dl class="indicadores" aria-label="Indicadores da formação na Expotech">
                <div class="indicador glass-card">
                    <dt>dia de formação</dt>
                    <dd>1</dd>
                </div>
                <div class="indicador glass-card">
                    <dt>horas, com certificado</dt>
                    <dd>8</dd>
                </div>
                <div class="indicador glass-card">
                    <dt>professores</dt>
                    <dd>10</dd>
                </div>
                <div class="indicador glass-card">
                    <dt>instrutores da CAPELA</dt>
                    <dd>5</dd>
                </div>
            </dl>
        </header>

        <div class="grid-2 expotech-conteudo">
            <div class="glass-panel prose">
                <h3 class="panel-title">Como foi</h3>
                <p>Em 1º de outubro de 2025, durante a Expotech, os cinco integrantes da equipe conduziram uma formação de 8 horas para 10 professores no <strong>CIEBP</strong> (Centro de Inovação da Educação Básica Paulista), com certificado.</p>
                <p>Muitos participantes não tinham formação na área de tecnologia. O foco foram as atividades do 4º bimestre da plataforma Start by Alura.</p>
            </div>
            <div class="glass-panel">
                <h3 class="panel-title">Ferramentas trabalhadas</h3>
                <ul class="ferramentas">
                    <li>
                        <strong>p5.js</strong>
                        <span>JavaScript para criar arte interativa, o mesmo tema da avaliação da Start by Alura no Ensino Médio.</span>
                    </li>
                    <li>
                        <strong>Google Colab</strong>
                        <span>Python direto no navegador, sem instalar nada.</span>
                    </li>
                </ul>
            </div>
        </div>

        <aside class="destaque" aria-label="Destaque">
            <p class="destaque-titulo">Dessa experiência nasceu a formação continuada de 2026–2027.</p>
            <p>Em 2026, a parceria com a Unidade Regional de Ensino Guarulhos Sul foi retomada pela curricularização da extensão e virou um acompanhamento ao longo do ano letivo. <a class="link-arrow" href="#formacao-continuada">Veja a formação continuada ↑</a></p>
        </aside>

        <div class="galeria-bloco">
            <h3 class="galeria-titulo">Fotos da formação</h3>
            <?php if ($fotosExpotech): ?>
                <div class="galeria<?= count($fotosExpotech) === 5 ? ' galeria-destaque' : '' ?>">
                    <?php foreach ($fotosExpotech as $i => $arquivo):
                        $nomeFoto = basename($arquivo);
                        [$altFoto, $classeFoto] = FOTOS_EXPOTECH[$nomeFoto] ?? ['Formação de professores conduzida pela CAPELA na Expotech, em 01/10/2025 (foto ' . ($i + 1) . ' de ' . count($fotosExpotech) . ')', ''];
                    ?>
                        <figure>
                            <img src="img/expotech/<?= e(rawurlencode($nomeFoto)) ?>" alt="<?= e($altFoto) ?>"<?= $classeFoto !== '' ? ' class="' . e($classeFoto) . '"' : '' ?> loading="lazy">
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="galeria-vazia"><?= preencher('3–4 fotos da formação em img/expotech/, só com professores e equipe, sem alunos') ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section-tight acoes-cta" aria-label="Continue navegando">
        <div class="btn-row">
            <a class="btn btn-primary" href="demandante.php">Conheça o demandante</a>
            <a class="btn btn-ghost" href="materiais.php">Ver materiais</a>
            <a class="btn btn-ghost" href="contato.php">Fale com a gente</a>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
