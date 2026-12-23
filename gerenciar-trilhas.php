<?php
require __DIR__ . '/partials/guard.php';

$trilhas = $crud_itens ?? [];
$total = count($trilhas);
$rotulo_total = $total === 1 ? '1 trilha' : $total . ' trilhas';
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container crud-pagina" aria-labelledby="titulo-crud">
        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Gestão de cadastros
                </p>
                <h1 id="titulo-crud">Trilhas</h1>
                <p>
                    Clique em uma trilha para ver os detalhes. Use os ícones no fim de cada linha
                    para editar ou excluir.
                </p>
            </div>
            <a class="btn btn-primary" href="index.php?pagina=gerenciar-trilha-form">Nova Trilha</a>
        </div>

        <p class="contagem crud-contagem" aria-label="<?php echo e($rotulo_total); ?> cadastradas"><?php echo e($rotulo_total); ?></p>

        <?php if ($trilhas === []): ?>
            <div class="card painel-vazio">
                <span class="painel-vazio__icone" aria-hidden="true">&#9678;</span>
                <h2>Nenhuma trilha cadastrada.</h2>
                <p>Crie a primeira trilha para organizar as atividades do catálogo.</p>
                <div class="painel-vazio__acoes">
                    <a class="btn btn-primary" href="index.php?pagina=gerenciar-trilha-form">Nova Trilha</a>
                </div>
            </div>
        <?php else: ?>
            <ul class="crud-lista">
                <?php foreach ($trilhas as $trilha): ?>
                    <?php
                    $nivel = (string) $trilha['nivel'];
                    $meta = 'Área: ' . $trilha['area_nome'];
                    if ((string) $trilha['duracao'] !== '') {
                        $meta .= ' · Duração: ' . $trilha['duracao'];
                    }
                    ?>
                    <li class="crud-lista__item">
                        <a class="crud-lista__link"
                           href="index.php?pagina=gerenciar-trilha&amp;id=<?php echo (int) $trilha['id']; ?>">
                            <span class="crud-lista__titulo">
                                <?php echo e($trilha['icone']); ?>
                                <?php echo e($trilha['nome']); ?>
                                <span class="badge <?php echo e(classe_nivel_trilha($nivel)); ?>"><?php echo e(rotulo_nivel_trilha($nivel)); ?></span>
                            </span>
                            <span class="crud-lista__meta"><?php echo e($meta); ?></span>
                        </a>
                        <?php
                        $crud_editar_url = 'index.php?pagina=gerenciar-trilha-form&id=' . (int) $trilha['id'];
                        $crud_excluir_acao = 'excluir_trilha';
                        $crud_pagina_lista = 'gerenciar-trilhas';
                        $crud_id = (int) $trilha['id'];
                        $crud_nome = (string) $trilha['nome'];
                        $crud_excluir_aviso = 'Excluir a trilha "' . $trilha['nome']
                            . '"? As atividades e o progresso vinculados a ela também serão removidos.';
                        require __DIR__ . '/partials/crud-acoes.php';
                        ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>

