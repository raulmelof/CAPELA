<?php
/**
 * Cabeçalho compartilhado. Antes de incluir, a página define:
 *   $pagina    chave da página atual em MENU_PRINCIPAL (destaca o item do menu)
 *   $titulo    título da página (sem o sufixo " | CAPELA")
 *   $descricao meta description / Open Graph
 * Opcionais: $canonico (caminho relativo, ex.: "material.php?serie=6&bim=1"), $ogTipo, $classeBody,
 *   $menuAtual ('page' por padrão; use 'true' quando a página é uma subpágina da seção do menu).
 * Este arquivo abre <main id="conteudo">; includes/footer.php fecha.
 */
require_once __DIR__ . '/config.php';

$pagina     = $pagina ?? '';
$titulo     = $titulo ?? SITE_NOME;
$descricao  = $descricao ?? 'CAPELA: startup acadêmica de Engenharia da Computação do IFSP Câmpus Guarulhos.';
$canonico   = $canonico ?? basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$ogTipo     = $ogTipo ?? 'website';
$classeBody = $classeBody ?? '';
$menuAtual  = ($menuAtual ?? 'page') === 'true' ? 'true' : 'page';
$tituloCompleto = ($pagina === 'inicio') ? 'CAPELA | Engenharia da Computação · IFSP Guarulhos' : $titulo . ' | CAPELA';
$urlCanonica = SITE_URL . ($canonico === 'index.php' ? '' : $canonico);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloCompleto) ?></title>
    <meta name="description" content="<?= e($descricao) ?>">
    <link rel="canonical" href="<?= e($urlCanonica) ?>">

    <meta property="og:type" content="<?= e($ogTipo) ?>">
    <meta property="og:site_name" content="CAPELA">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:title" content="<?= e($tituloCompleto) ?>">
    <meta property="og:description" content="<?= e($descricao) ?>">
    <meta property="og:url" content="<?= e($urlCanonica) ?>">
    <meta property="og:image" content="<?= e(SITE_URL) ?>img/logo-capela-og.png">
    <meta property="og:image:alt" content="Logotipo da CAPELA">
    <meta name="twitter:card" content="summary">

    <link rel="icon" type="image/png" href="img/logo-capela-sm.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= ASSET_VERSAO ?>">
    <script>document.documentElement.classList.add('js');</script>
</head>

<body class="<?= e($classeBody) ?>">
    <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand" aria-label="CAPELA, página inicial">
                <img src="img/logo-capela-sm.png" alt="Logotipo da CAPELA" width="44" height="44">
                <span>CAPELA</span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal">
                <span class="nav-toggle-bar" aria-hidden="true"></span>
                <span class="sr-only">Abrir menu</span>
            </button>

            <nav id="menu-principal" class="site-nav" aria-label="Menu principal">
                <button class="nav-close" type="button">
                    <span aria-hidden="true">&times;</span>
                    <span class="sr-only">Fechar menu</span>
                </button>
                <ul>
                    <?php foreach (MENU_PRINCIPAL as $chave => [$rotulo, $arquivo]): ?>
                        <li><a href="<?= e($arquivo) ?>" <?= $chave === $pagina ? 'aria-current="' . $menuAtual . '"' : '' ?>><?= e($rotulo) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="nav-overlay" hidden></div>
        </div>
    </header>

    <main id="conteudo" tabindex="-1">
