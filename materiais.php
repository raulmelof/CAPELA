<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/materiais.php';

$pagina = 'materiais';
$titulo = 'Materiais para professores';
$descricao = 'Guias de apoio para professores de Tecnologia e Inovação (6º ao 9º ano) e Programação (Ensino Médio) da rede estadual paulista: atividades resolvidas, plano de aula e roteiro de videoaula.';

$guias = materiais_todos();
$stats = materiais_estatisticas();
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <header class="page-hero">
        <span class="eyebrow">Material de apoio</span>
        <h1 class="page-title">Materiais para professores</h1>
        <p class="lead">Guias para quem vai conduzir as aulas de <strong>Tecnologia e Inovação</strong> (6º ao 9º ano) e de <strong>Programação</strong> (Ensino Médio) com a plataforma Start by Alura, mesmo sem formação em computação. Cada guia explica os conceitos com exemplos do dia a dia, resolve atividades passo a passo e traz um plano de aula e o roteiro da videoaula do bimestre.</p>
    </header>

    <section class="section-tight" aria-labelledby="h-o-que-tem">
        <h2 class="sr-only" id="h-o-que-tem">O que cada guia traz</h2>
        <ul class="guia-itens">
            <li class="glass-card"><strong>Visão geral</strong> do bimestre: o que a turma faz e qual é o projeto final</li>
            <li class="glass-card"><strong>Conceitos</strong> explicados com analogias do dia a dia</li>
            <li class="glass-card"><strong>Atividades resolvidas</strong> passo a passo, com o resultado esperado</li>
            <li class="glass-card"><strong>Erros comuns</strong> dos alunos e como ajudar</li>
            <li class="glass-card"><strong>Aula de 50 minutos</strong> sugerida, etapa por etapa</li>
            <li class="glass-card"><strong>Roteiro da videoaula</strong> (gravação prevista para 2027)</li>
        </ul>
        <p class="text-muted materiais-resumo"><?= (int) $stats['guias'] ?> guias prontos · <?= (int) $stats['atividades'] ?> atividades resolvidas · <?= (int) $stats['roteiros'] ?> roteiros de videoaula. Todos podem ser impressos ou salvos em PDF pelo navegador.</p>
    </section>

    <section class="section-tight" aria-labelledby="h-grade">
        <div class="section-head">
            <h2 id="h-grade">Escolha a série e o bimestre</h2>
            <p>1º e 2º bimestre disponíveis. O 3º e o 4º bimestre estão previstos para 2027.</p>
        </div>

        <div class="grade-materiais" role="table" aria-label="Guias por série e bimestre">
            <div class="grade-linha grade-cabecalho" role="row">
                <span role="columnheader">Série</span>
                <?php foreach (MATERIAIS_BIMESTRES_TODOS as $b): ?>
                    <span role="columnheader"><?= $b ?>º bimestre</span>
                <?php endforeach; ?>
            </div>
            <?php foreach (MATERIAIS_SERIES as $chave => $s): ?>
                <div class="grade-linha" role="row">
                    <div class="grade-serie" role="rowheader">
                        <strong><?= e($s['nome']) ?></strong>
                        <span><?= e($s['etapa']) ?></span>
                        <span class="grade-comp"><?= e($s['componente']) ?> · <?= e($s['ambiente']) ?></span>
                    </div>
                    <?php foreach (MATERIAIS_BIMESTRES_TODOS as $b): ?>
                        <?php $g = $guias[(string) $chave][$b] ?? null; ?>
                        <div class="grade-celula" role="cell">
                            <?php if ($g): ?>
                                <a class="guia-card" href="<?= e(materiais_url((string) $chave, $b)) ?>">
                                    <span class="guia-card-bim"><?= $b ?>º bimestre</span>
                                    <span class="guia-card-titulo"><?= e($g['titulo']) ?></span>
                                    <span class="guia-card-info"><?= count($g['atividades']) ?> atividades · roteiro de videoaula</span>
                                </a>
                            <?php else: ?>
                                <div class="guia-card guia-card-futuro" aria-disabled="true">
                                    <span class="guia-card-bim"><?= $b ?>º bimestre</span>
                                    <span class="guia-card-titulo">Previsto para 2027</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section-tight" aria-labelledby="h-fontes">
        <div class="glass-panel prose fontes">
            <h2 class="panel-title" id="h-fontes">Como montamos a sequência dos bimestres</h2>
            <p>O escopo-sequência completo de 2026 fica no repositório da Secretaria da Educação, com acesso restrito a servidores. Por isso, a distribuição de temas por bimestre destes guias foi reconstruída a partir de fontes públicas de 2025 e 2026, listadas abaixo. Cada guia indica a sua base e o que ainda precisa ser conferido. <strong>Confira sempre o escopo-sequência vigente da sua escola.</strong></p>
            <ul>
                <li>SEDUC-SP. <em>Documento Orientador: Plataformas Educacionais 2026</em> (4ª edição): a Start by Alura atende do 6º ano do Ensino Fundamental à 3ª série do Ensino Médio, com programação em blocos no StartLab.</li>
                <li>SEDUC-SP. <em>Guia de Apoio ao Planejamento Escolar 2025</em>: componente Programação no Ensino Médio (2ª e 3ª séries do itinerário de Matemática e Ciências da Natureza), uso de VS Code e Google Colab nos projetos e composição da nota bimestral. <a href="http://www.udemo.org.br/2025/Anexos/Guia-Planejamento-Escolar-2025.pdf" target="_blank" rel="noopener">Cópia pública (PDF) ↗</a></li>
                <li>SEDUC-SP / Unidades Regionais de Ensino. Comunicado sobre a <em>Avaliação da unidade da Start by Alura</em> (2025): unidades avaliadas no 1º bimestre, entre elas “Lógica de programação: exploração criativa” (6º ano) e “Autômatos: criando uma simulação de um Robô em Marte” (9º ano).</li>
                <li>Alura. <a href="https://www.alura.com.br/artigos/alura-start-transformando-educacao-escolas" target="_blank" rel="noopener">Como a Alura Start está transformando a educação ↗</a> (atualizado em 16/04/2026): cita “Scratch: aventuras geométricas com Recursão” (9º ano).</li>
                <li>Turmas e estúdios públicos de professores da rede no Scratch, que registram projetos dos cursos da Start (por exemplo, “Lógica de programação: desenvolvendo a missão labirinto”, 7º ano; “Projeto Listas: jogo de cartas”, 3ª série; “Jogo estilo Pong”).</li>
            </ul>
        </div>
    </section>

    <p class="guia-rodape">Material de apoio independente produzido pela startup acadêmica CAPELA (IFSP Guarulhos). Não é material oficial da SEDUC-SP nem da Alura. Confira sempre o escopo-sequência vigente.</p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
