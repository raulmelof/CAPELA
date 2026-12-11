<?php
/**
 * Configurações e funções compartilhadas do site da CAPELA.
 * PHP puro, sem dependências: incluído por includes/header.php.
 */

const SITE_URL  = 'https://capela.extencom.gru.br/';
const SITE_NOME = 'CAPELA';

/** Versão dos arquivos estáticos (muda o endereço do CSS/JS e evita cache antigo após publicar). */
const ASSET_VERSAO = '2026121010';
const EMAIL_GRUPO = 'raul.m@aluno.ifsp.edu.br';

/** Menu principal: chave da página => [rótulo, arquivo]. A ordem aqui é a ordem do menu. */
const MENU_PRINCIPAL = [
    'inicio'     => ['Início', 'index.php'],
    'sobre'      => ['Quem Somos', 'sobre.php'],
    'equipe'     => ['Equipe', 'personas.php'],
    'swot'       => ['Análise SWOT', 'swot.php'],
    'contato'    => ['Contato', 'contato.php'],
    'demandante' => ['Demandante', 'demandante.php'],
    'acoes'      => ['Ações', 'acoes.php'],
    'materiais'  => ['Materiais', 'materiais.php'],
];

/** Escapa texto para HTML. */
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** Marca visível de informação pendente, no formato [PREENCHER: descrição]. */
function preencher(string $descricao): string
{
    return '<mark class="preencher">[PREENCHER: ' . e($descricao) . ']</mark>';
}

/**
 * Foto do integrante ou, se o arquivo não existir, avatar com as iniciais.
 * $m é um item de includes/dados_equipe.php.
 */
function avatar(array $m, string $classe = 'avatar'): string
{
    $foto = $m['foto'] ?? '';
    if ($foto !== '' && is_file(__DIR__ . '/../' . $foto)) {
        return '<img src="' . e($foto) . '" class="' . e($classe) . '" alt="Foto de ' . e($m['nome']) . '" loading="lazy">';
    }
    return '<span class="' . e($classe) . ' avatar-iniciais" role="img" aria-label="Avatar de '
        . e($m['nome']) . ' (foto ainda não publicada)">' . e($m['iniciais']) . '</span>';
}
