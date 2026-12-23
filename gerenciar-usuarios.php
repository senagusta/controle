<?php
require __DIR__ . '/partials/guard.php';

$usuarios = $crud_itens ?? [];
$total = count($usuarios);
$rotulo_total = $total === 1 ? '1 usuário' : $total . ' usuários';
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container crud-pagina" aria-labelledby="titulo-crud">
        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Gestão de cadastros
                </p>
                <h1 id="titulo-crud">Usuários</h1>
                <p>
                    Clique em um usuário para ver os detalhes. Use os ícones no fim de cada linha
                    para editar ou excluir.
                </p>
            </div>
            <a class="btn btn-primary" href="index.php?pagina=gerenciar-usuario-form">Novo Usuário</a>
        </div>

        <p class="contagem crud-contagem" aria-label="<?php echo e($rotulo_total); ?> cadastrados"><?php echo e($rotulo_total); ?></p>

        <?php if ($usuarios === []): ?>
            <div class="card painel-vazio">
                <span class="painel-vazio__icone" aria-hidden="true">&#9678;</span>
                <h2>Nenhum usuário cadastrado.</h2>
                <p>Crie o primeiro usuário para começar a gestão de contas.</p>
                <div class="painel-vazio__acoes">
                    <a class="btn btn-primary" href="index.php?pagina=gerenciar-usuario-form">Novo Usuário</a>
                </div>
            </div>
        <?php else: ?>
            <ul class="crud-lista">
                <?php foreach ($usuarios as $usuario): ?>
                    <li class="crud-lista__item">
                        <a class="crud-lista__link"
                           href="index.php?pagina=gerenciar-usuario&amp;id=<?php echo (int) $usuario['id']; ?>">
                            <span class="crud-lista__titulo"><?php echo e($usuario['nome']); ?></span>
                            <span class="crud-lista__meta">
                                <?php echo e($usuario['email']); ?>
                                <span aria-hidden="true">&bull;</span>
                                Cadastrado em <?php echo e(formatar_datahora((string) $usuario['criado_em'])); ?>
                            </span>
                        </a>
                        <?php
                        $crud_editar_url = 'index.php?pagina=gerenciar-usuario-form&id=' . (int) $usuario['id'];
                        $crud_excluir_acao = 'excluir_usuario';
                        $crud_pagina_lista = 'gerenciar-usuarios';
                        $crud_id = (int) $usuario['id'];
                        $crud_nome = (string) $usuario['nome'];
                        $crud_excluir_aviso = 'Excluir o usuário "' . $usuario['nome']
                            . '"? As trilhas iniciadas e as atividades concluídas por ele também serão removidas.';
                        require __DIR__ . '/partials/crud-acoes.php';
                        ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>

