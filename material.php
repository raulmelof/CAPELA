<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/materiais.php';

// Os parâmetros só são usados para escolher um item da lista permitida (ver includes/materiais.php).
$guia = materiais_carregar($_GET['serie'] ?? null, $_GET['bim'] ?? null);

$pagina = 'materiais';

if ($guia === null) {
    http_response_code(404);
    $titulo = 'Guia não encontrado';
    $descricao = 'O guia de apoio solicitado não existe. Veja a lista de materiais da CAPELA.';
    $canonico = 'materiais.php';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="container container-narrow section">
        <div class="glass-panel">
            <span class="eyebrow">Materiais</span>
            <h1 class="page-title">Guia não encontrado</h1>
            <p class="lead">Não existe guia para a série e o bimestre informados. Os guias disponíveis cobrem o 1º e o 2º bimestre do 6º ao 9º ano e da 1ª à 3ª série do Ensino Médio.</p>
            <p class="btn-row guia-404-acoes"><a class="btn btn-primary" href="materiais.php">Ver todos os materiais</a></p>
        </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$s = $guia['serie'];
$bim = $guia['bimestre'];
$titulo = $guia['titulo'] . ' · ' . $s['nome'] . ' · ' . $bim . 'º bimestre';
$descricao = 'Guia de apoio ao professor (' . $s['componente'] . ', ' . $s['nome'] . ', ' . $bim . 'º bimestre): conceitos explicados, atividades resolvidas, erros comuns, plano de aula e roteiro de videoaula.';
$canonico = materiais_url($guia['serie_chave'], (string) $bim);
$ogTipo = 'article';
$classeBody = 'pagina-guia';
$menuAtual = 'true'; // o item "Materiais" é a seção; a página atual é o guia (marcado no breadcrumb)

$outroBim = $bim === 1 ? '2' : '1';
$secoes = [
    'visao-geral' => 'Visão geral do bimestre',
    'conceitos'   => 'Conceitos para quem não é da área',
    'atividades'  => 'Atividades resolvidas passo a passo',
    'erros'       => 'Erros comuns e como ajudar',
    'aula'        => 'Sugestão de aula de 50 minutos',
    'roteiro'     => 'Roteiro da videoaula',
];
$rotulosCodigo = ['blocos' => 'Blocos (descritos em texto)', 'javascript' => 'JavaScript', 'python' => 'Python'];

require __DIR__ . '/includes/header.php';
?>

<article class="guia container">
    <nav class="breadcrumb no-print" aria-label="Você está em">
        <ol>
            <li><a href="materiais.php">Materiais</a></li>
            <li><?= e($s['nome']) ?></li>
            <li aria-current="page"><?= $bim ?>º bimestre</li>
        </ol>
    </nav>

    <header class="guia-hero glass-panel">
        <span class="eyebrow">Guia de apoio ao professor · <?= e($s['componente']) ?></span>
        <h1><?= e($guia['titulo']) ?></h1>
        <p class="guia-meta">
            <span class="chip"><?= e($s['nome']) ?> · <?= e($s['etapa']) ?></span>
            <span class="chip"><?= $bim ?>º bimestre</span>
            <span class="chip"><?= e($guia['ambiente']) ?></span>
        </p>
        <p class="lead"><?= materiais_fmt($guia['resumo']) ?></p>

        <p class="aviso-video" role="note"><strong>Videoaula:</strong> roteiro pronto, gravação prevista para 2027.</p>

        <div class="guia-base">
            <p><strong>Unidade de referência na plataforma:</strong> <?= materiais_fmt($guia['unidade']) ?></p>
            <p><strong>Base deste guia:</strong> <?= materiais_fmt($guia['base']) ?></p>
            <p><?= preencher($guia['conferir']) ?></p>
        </div>

        <div class="btn-row no-print">
            <button type="button" class="btn btn-primary" data-imprimir>Imprimir / salvar PDF</button>
            <a class="btn btn-ghost" href="<?= e(materiais_url($guia['serie_chave'], $outroBim)) ?>">Ver o <?= $outroBim ?>º bimestre</a>
            <a class="btn btn-ghost" href="materiais.php">Todos os materiais</a>
        </div>
    </header>

    <nav class="guia-sumario glass-card no-print" aria-label="Sumário do guia">
        <h2>Neste guia</h2>
        <ol>
            <?php foreach ($secoes as $id => $nome): ?>
                <li><a href="#<?= $id ?>"><?= e($nome) ?></a></li>
            <?php endforeach; ?>
        </ol>
    </nav>

    <!-- 1. Visão geral -->
    <section class="guia-secao" id="visao-geral" aria-labelledby="h-visao-geral">
        <h2 id="h-visao-geral"><span class="num">1</span> <?= e($secoes['visao-geral']) ?></h2>
        <div class="grid-3 visao-grid">
            <div class="glass-card">
                <h3>O que os alunos fazem na plataforma</h3>
                <p><?= materiais_fmt($guia['visao_geral']['plataforma']) ?></p>
            </div>
            <div class="glass-card">
                <h3>Conceitos do bimestre</h3>
                <ul>
                    <?php foreach ($guia['visao_geral']['conceitos'] as $c): ?>
                        <li><?= materiais_fmt($c) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="glass-card">
                <h3>Projeto final</h3>
                <p><?= materiais_fmt($guia['visao_geral']['projeto']) ?></p>
            </div>
        </div>
    </section>

    <!-- 2. Conceitos -->
    <section class="guia-secao" id="conceitos" aria-labelledby="h-conceitos">
        <h2 id="h-conceitos"><span class="num">2</span> <?= e($secoes['conceitos']) ?></h2>
        <div class="grid-2">
            <?php foreach ($guia['conceitos'] as $c): ?>
                <div class="glass-card conceito">
                    <h3><?= e($c['nome']) ?></h3>
                    <p><?= materiais_fmt($c['explicacao']) ?></p>
                    <p class="analogia"><span class="analogia-rotulo">No dia a dia:</span> <?= materiais_fmt($c['analogia']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 3. Atividades -->
    <section class="guia-secao" id="atividades" aria-labelledby="h-atividades">
        <h2 id="h-atividades"><span class="num">3</span> <?= e($secoes['atividades']) ?></h2>
        <p class="text-muted">Atividades originais da CAPELA, no estilo das que os alunos fazem no bimestre. Faça cada uma antes da aula: assim você já conhece os pontos em que a turma costuma travar.</p>
        <?php if (in_array('blocos', array_column($guia['atividades'], 'tipo_codigo'), true)): ?>
            <p class="legenda-blocos"><strong>Como ler os blocos:</strong> cada linha é um bloco, com os nomes usados no Scratch em português (no StartLab, nomes e cores podem variar um pouco). Números entre <code>( )</code> são valores que você digita; textos e opções de menu ficam entre <code>[ ]</code>; condições ficam entre <code>&lt; &gt;</code>. Os blocos recuados ficam <em>dentro</em> do bloco de cima, até a palavra <code>fim</code>.</p>
        <?php endif; ?>
        <?php foreach ($guia['atividades'] as $i => $a): ?>
            <div class="glass-card atividade" id="atividade-<?= $i + 1 ?>">
                <h3><span class="atividade-num">Atividade <?= $i + 1 ?></span> <?= e($a['titulo']) ?></h3>
                <p class="atividade-objetivo"><strong>Objetivo:</strong> <?= materiais_fmt($a['objetivo']) ?></p>
                <p><strong>Enunciado para a turma:</strong> <?= materiais_fmt($a['enunciado']) ?></p>
                <h4>Passo a passo</h4>
                <ol class="passos">
                    <?php foreach ($a['passos'] as $p): ?>
                        <li><?= materiais_fmt($p) ?></li>
                    <?php endforeach; ?>
                </ol>
                <h4>Solução: <?= e($rotulosCodigo[$a['tipo_codigo']] ?? 'Código') ?></h4>
                <pre class="codigo codigo-<?= e($a['tipo_codigo']) ?>"><code><?= e($a['codigo']) ?></code></pre>
                <p class="resultado"><strong>Resultado esperado:</strong> <?= materiais_fmt($a['resultado']) ?></p>
                <?php if (!empty($a['dica'])): ?>
                    <p class="dica"><strong>Dica para a aula:</strong> <?= materiais_fmt($a['dica']) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- 4. Erros comuns -->
    <section class="guia-secao" id="erros" aria-labelledby="h-erros">
        <h2 id="h-erros"><span class="num">4</span> <?= e($secoes['erros']) ?></h2>
        <div class="tabela-wrap">
            <table class="tabela">
                <thead>
                    <tr>
                        <th scope="col">O que acontece</th>
                        <th scope="col">Por que acontece</th>
                        <th scope="col">Como ajudar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guia['erros'] as $er): ?>
                        <tr>
                            <td><?= materiais_fmt($er['erro']) ?></td>
                            <td><?= materiais_fmt($er['causa']) ?></td>
                            <td><?= materiais_fmt($er['ajuda']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- 5. Aula de 50 minutos -->
    <section class="guia-secao" id="aula" aria-labelledby="h-aula">
        <h2 id="h-aula"><span class="num">5</span> <?= e($secoes['aula']) ?></h2>
        <ol class="linha-aula">
            <?php foreach ($guia['aula'] as $etapa): ?>
                <li class="glass-card">
                    <span class="tempo"><?= e($etapa['tempo']) ?></span>
                    <div>
                        <h3><?= e($etapa['etapa']) ?></h3>
                        <p><?= materiais_fmt($etapa['descricao']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <!-- 6. Roteiro da videoaula -->
    <section class="guia-secao" id="roteiro" aria-labelledby="h-roteiro">
        <h2 id="h-roteiro"><span class="num">6</span> <?= e($secoes['roteiro']) ?></h2>
        <p class="aviso-video" role="note"><strong>Videoaula:</strong> roteiro pronto, gravação prevista para 2027.</p>
        <p><strong>Título:</strong> <?= e($guia['roteiro']['titulo']) ?> · <strong>Duração prevista:</strong> <?= e($guia['roteiro']['duracao']) ?></p>
        <div class="tabela-wrap">
            <table class="tabela roteiro">
                <thead>
                    <tr>
                        <th scope="col">Tempo</th>
                        <th scope="col">Parte</th>
                        <th scope="col">O que falar</th>
                        <th scope="col">O que mostrar na tela</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guia['roteiro']['cenas'] as $cena): ?>
                        <tr>
                            <td class="nowrap"><?= e($cena['tempo']) ?></td>
                            <td><strong><?= e($cena['parte']) ?></strong></td>
                            <td><?= materiais_fmt($cena['fala']) ?></td>
                            <td><?= materiais_fmt($cena['tela']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer class="guia-rodape">
        <p>Material de apoio independente produzido pela startup acadêmica CAPELA (IFSP Guarulhos). Não é material oficial da SEDUC-SP nem da Alura. Confira sempre o escopo-sequência vigente.</p>
    </footer>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>
