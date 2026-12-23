<?php
require __DIR__ . '/partials/guard.php';

$areas = $crud_itens ?? [];
$total = count($areas);
$rotulo_total = $total === 1 ? '1 área' : $total . ' áreas';
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container crud-pagina" aria-labelledby="titulo-crud">
        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Gestão de cadastros
                </p>
                <h1 id="titulo-crud">Áreas</h1>
                <p>
                    Clique em uma área para ver os detalhes. Use os ícones no fim de cada linha
                    para editar ou excluir.
                </p>
            </div>
            <a class="btn btn-primary" href="index.php?pagina=gerenciar-area-form">Nova Área</a>
        </div>

        <p class="contagem crud-contagem" aria-label="<?php echo e($rotulo_total); ?> cadastradas"><?php echo e($rotulo_total); ?></p>

        <?php if ($areas === []): ?>
            <div class="card painel-vazio">
                <span class="painel-vazio__icone" aria-hidden="true">&#9678;</span>
                <h2>Nenhuma área cadastrada.</h2>
                <p>Crie a primeira área para organizar as trilhas do catálogo.</p>
                <div class="painel-vazio__acoes">
                    <a class="btn btn-primary" href="index.php?pagina=gerenciar-area-form">Nova Área</a>
                </div>
            </div>
        <?php else: ?>
            <ul class="crud-lista">
                <?php foreach ($areas as $area): ?>
                    <li class="crud-lista__item">
                        <a class="crud-lista__link"
                           href="index.php?pagina=gerenciar-area&amp;id=<?php echo (int) $area['id']; ?>">
                            <span class="crud-lista__titulo">
                                <?php echo e($area['icone']); ?>
                                <?php echo e($area['nome']); ?>
                                <?php if ($area['badge'] !== ''): ?>
                                    <span class="badge <?php echo e($area['classe_badge']); ?>"><?php echo e($area['badge']); ?></span>
                                <?php endif; ?>
                            </span>
                            <span class="crud-lista__meta"><?php echo e($area['resumo']); ?></span>
                        </a>
                        <?php
                        $crud_editar_url = 'index.php?pagina=gerenciar-area-form&id=' . (int) $area['id'];
                        $crud_excluir_acao = 'excluir_area';
                        $crud_pagina_lista = 'gerenciar-areas';
                        $crud_id = (int) $area['id'];
                        $crud_nome = (string) $area['nome'];
                        $crud_excluir_aviso = 'Excluir a área "' . $area['nome']
                            . '"? As trilhas e atividades vinculadas a ela também serão removidas.';
                        require __DIR__ . '/partials/crud-acoes.php';
                        ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>

