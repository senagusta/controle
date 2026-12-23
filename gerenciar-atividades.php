<?php
require __DIR__ . '/partials/guard.php';

$atividades = $crud_itens ?? [];
$total = count($atividades);
$rotulo_total = $total === 1 ? '1 atividade' : $total . ' atividades';
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container crud-pagina" aria-labelledby="titulo-crud">
        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Gestão de cadastros
                </p>
                <h1 id="titulo-crud">Atividades</h1>
                <p>
                    Clique em uma atividade para ver os detalhes. Use os ícones no fim de cada linha
                    para editar ou excluir.
                </p>
            </div>
            <a class="btn btn-primary" href="index.php?pagina=gerenciar-atividade-form">Nova Atividade</a>
        </div>

        <p class="contagem crud-contagem" aria-label="<?php echo e($rotulo_total); ?> cadastradas"><?php echo e($rotulo_total); ?></p>

        <?php if ($atividades === []): ?>
            <div class="card painel-vazio">
                <span class="painel-vazio__icone" aria-hidden="true">&#9678;</span>
                <h2>Nenhuma atividade cadastrada.</h2>
                <p>Crie a primeira atividade para preencher as trilhas do catálogo.</p>
                <div class="painel-vazio__acoes">
                    <a class="btn btn-primary" href="index.php?pagina=gerenciar-atividade-form">Nova Atividade</a>
                </div>
            </div>
        <?php else: ?>
            <ul class="crud-lista">
                <?php foreach ($atividades as $atividade): ?>
                    <li class="crud-lista__item">
                        <a class="crud-lista__link"
                           href="index.php?pagina=gerenciar-atividade&amp;id=<?php echo (int) $atividade['id']; ?>">
                            <span class="crud-lista__titulo">
                                #<?php echo (int) $atividade['posicao']; ?>
                                <?php echo e($atividade['titulo']); ?>
                            </span>
                            <span class="crud-lista__meta">Trilha: <?php echo e($atividade['trilha_nome']); ?> · Área: <?php echo e($atividade['area_nome']); ?></span>
                        </a>
                        <?php
                        $crud_editar_url = 'index.php?pagina=gerenciar-atividade-form&id=' . (int) $atividade['id'];
                        $crud_excluir_acao = 'excluir_atividade';
                        $crud_pagina_lista = 'gerenciar-atividades';
                        $crud_id = (int) $atividade['id'];
                        $crud_nome = $atividade['titulo'];
                        $crud_excluir_aviso = 'Excluir a atividade "' . $atividade['titulo']
                            . '"? As conclusões vinculadas a ela também serão removidas.';
                        require __DIR__ . '/partials/crud-acoes.php';
                        ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>

