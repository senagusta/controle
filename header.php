<?php
// Versão dos assets baseada na data de modificação: evita cache antigo durante o desenvolvimento.
$versao_css = (int) filemtime(__DIR__ . '/../../assets/css/estilo.css');
$versao_js = (int) filemtime(__DIR__ . '/../../assets/js/app.js');
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TechPath: descubra áreas da tecnologia, inicie trilhas e acompanhe seu progresso.">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="assets/css/estilo.css?v=<?php echo $versao_css; ?>">
    <script src="assets/js/app.js?v=<?php echo $versao_js; ?>" defer></script>
</head>
<body>
    <a class="skip-link" href="#conteudo">Pular para o conteúdo principal</a>

    <header class="cabecalho">
        <div class="container cabecalho__interno">
            <a class="logo" href="index.php?pagina=home" aria-label="TechPath - página inicial">
                <span class="logo__marca" aria-hidden="true">&gt;_</span>
                <span class="logo__texto">TechPath</span>
            </a>

            <button class="menu-botao" type="button" id="menu-botao"
                    aria-controls="menu-principal" aria-expanded="false">
                <span class="menu-botao__icone" aria-hidden="true"></span>
                <span>Menu</span>
            </button>

            <nav class="menu" id="menu-principal" aria-label="Navegação principal">
                <ul class="menu__lista">
                    <li>
                        <a class="menu__link" href="index.php?pagina=home"<?php if (($pagina ?? 'home') === 'home') echo ' aria-current="page"'; ?>>Home</a>
                    </li>
                    <li>
                        <a class="menu__link" href="index.php?pagina=areas"<?php if (in_array(($pagina ?? ''), ['areas', 'area'], true)) echo ' aria-current="page"'; ?>>Áreas</a>
                    </li>
                    <?php if (!empty($usuario_logado)): ?>
                        <li>
                            <a class="menu__link" href="index.php?pagina=trilhas"<?php if (in_array(($pagina ?? ''), ['trilhas', 'trilha'], true)) echo ' aria-current="page"'; ?>>Trilhas</a>
                        </li>
                        <li>
                            <a class="menu__link" href="index.php?pagina=painel"<?php if (($pagina ?? '') === 'painel') echo ' aria-current="page"'; ?>>Meu painel</a>
                        </li>
                        <li>
                            <a class="btn btn-outline btn-sm" href="index.php?pagina=logout">Sair<span class="visualmente-oculto"> da conta</span></a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a class="btn btn-outline btn-sm" href="index.php?pagina=login"<?php if (($pagina ?? '') === 'login') echo ' aria-current="page"'; ?>>Entrar</a>
                        </li>
                        <li>
                            <a class="btn btn-primary btn-sm" href="index.php?pagina=cadastro"<?php if (($pagina ?? '') === 'cadastro') echo ' aria-current="page"'; ?>>Criar conta</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
