<?php
/**
 * Catálogo dos guias de apoio (Etapa 2) e funções para carregá-los com segurança.
 * O conteúdo de cada guia fica em materiais/conteudo/{serie}-{bimestre}.php e
 * retorna um array (ver materiais/conteudo/LEIA-ME.md).
 */

/** Séries atendidas. A chave é o valor aceito no parâmetro ?serie= de material.php. */
const MATERIAIS_SERIES = [
    '6'   => ['nome' => '6º ano',   'etapa' => 'Ensino Fundamental · Anos Finais', 'componente' => 'Tecnologia e Inovação', 'ambiente' => 'Programação em blocos (StartLab)'],
    '7'   => ['nome' => '7º ano',   'etapa' => 'Ensino Fundamental · Anos Finais', 'componente' => 'Tecnologia e Inovação', 'ambiente' => 'Programação em blocos (StartLab)'],
    '8'   => ['nome' => '8º ano',   'etapa' => 'Ensino Fundamental · Anos Finais', 'componente' => 'Tecnologia e Inovação', 'ambiente' => 'Programação em blocos (StartLab)'],
    '9'   => ['nome' => '9º ano',   'etapa' => 'Ensino Fundamental · Anos Finais', 'componente' => 'Tecnologia e Inovação', 'ambiente' => 'Programação em blocos (StartLab)'],
    '1em' => ['nome' => '1ª série', 'etapa' => 'Ensino Médio', 'componente' => 'Programação', 'ambiente' => 'JavaScript (p5.js)'],
    '2em' => ['nome' => '2ª série', 'etapa' => 'Ensino Médio', 'componente' => 'Programação', 'ambiente' => 'JavaScript (p5.js)'],
    '3em' => ['nome' => '3ª série', 'etapa' => 'Ensino Médio', 'componente' => 'Programação', 'ambiente' => 'JavaScript e Python'],
];

/** Bimestres com guia pronto. Os demais aparecem como "Previsto para 2027". */
const MATERIAIS_BIMESTRES_PRONTOS = ['1', '2'];
const MATERIAIS_BIMESTRES_TODOS   = ['1', '2', '3', '4'];

/** Lista permitida (whitelist) de guias: "6-1", "6-2", ..., "3em-2". */
function materiais_chaves(): array
{
    $chaves = [];
    foreach (array_keys(MATERIAIS_SERIES) as $serie) {
        foreach (MATERIAIS_BIMESTRES_PRONTOS as $bim) {
            $chaves[] = (string) $serie . '-' . $bim;
        }
    }
    return $chaves;
}

/**
 * Carrega um guia. Só monta o caminho do arquivo a partir de um valor da lista
 * permitida (comparação estrita), nunca diretamente da entrada do usuário.
 * Retorna null se a combinação não existir.
 */
function materiais_carregar($serie, $bim): ?array
{
    if (!is_string($serie) || !is_string($bim)) {
        return null;
    }
    $pedido = $serie . '-' . $bim;
    foreach (materiais_chaves() as $chave) {
        if ($chave === $pedido) {
            $arquivo = __DIR__ . '/../materiais/conteudo/' . $chave . '.php';
            if (!is_file($arquivo)) {
                return null;
            }
            $guia = require $arquivo;
            if (!is_array($guia)) {
                return null;
            }
            $guia['chave'] = $chave;
            $guia['serie_chave'] = (string) $serie;
            $guia['bimestre'] = (int) $bim;
            $guia['serie'] = MATERIAIS_SERIES[$serie];
            return $guia;
        }
    }
    return null;
}

/** Endereço de um guia. */
function materiais_url(string $serie, string $bim): string
{
    return 'material.php?serie=' . rawurlencode($serie) . '&bim=' . rawurlencode($bim);
}

/** Todos os guias prontos, agrupados por série. */
function materiais_todos(): array
{
    $todos = [];
    foreach (array_keys(MATERIAIS_SERIES) as $serie) {
        foreach (MATERIAIS_BIMESTRES_PRONTOS as $bim) {
            $guia = materiais_carregar((string) $serie, $bim);
            if ($guia !== null) {
                $todos[(string) $serie][$bim] = $guia;
            }
        }
    }
    return $todos;
}

/** Números calculados a partir do que foi de fato produzido (usados em acoes.php). */
function materiais_estatisticas(): array
{
    $guias = 0;
    $atividades = 0;
    $roteiros = 0;
    $conceitos = 0;
    $series = 0;
    foreach (materiais_todos() as $porBimestre) {
        $series++;
        foreach ($porBimestre as $guia) {
            $guias++;
            $atividades += count($guia['atividades'] ?? []);
            $conceitos += count($guia['conceitos'] ?? []);
            if (!empty($guia['roteiro']['cenas'])) {
                $roteiros++;
            }
        }
    }
    return compact('series', 'guias', 'atividades', 'roteiros', 'conceitos');
}

/**
 * Formatação mínima para os textos dos guias: escapa o HTML e converte
 * `código` em <code> e **destaque** em <strong>.
 */
function materiais_fmt(string $texto): string
{
    $html = e($texto);
    $html = preg_replace('/`([^`]+)`/', '<code>$1</code>', $html);
    $html = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $html);
    return $html;
}
