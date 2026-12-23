<?php
require __DIR__ . '/partials/guard.php';

$usuario = $crud_item ?? null;

if ($usuario === null) {
    return;
}
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container crud-pagina" aria-labelledby="titulo-crud">
        <a class="link-voltar" href="index.php?pagina=gerenciar-usuarios"><span aria-hidden="true">&larr;</span> Voltar para usuários</a>

        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Detalhes do usuário
                </p>
                <h1 id="titulo-crud"><?php echo e($usuario['nome']); ?></h1>
                <p><?php echo e($usuario['email']); ?></p>
            </div>
            <a class="btn btn-primary" href="index.php?pagina=gerenciar-usuario-form&amp;id=<?php echo (int) $usuario['id']; ?>">Editar usuário</a>
        </div>

        <article class="card crud-detalhe" aria-labelledby="titulo-atributos">
            <h2 id="titulo-atributos" class="visualmente-oculto">Atributos do usuário</h2>
            <dl class="crud-detalhe__atributos">
                <div class="crud-detalhe__atributo">
                    <dt>ID</dt>
                    <dd><?php echo (int) $usuario['id']; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Nome</dt>
                    <dd><?php echo e($usuario['nome']); ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>E-mail</dt>
                    <dd><?php echo e($usuario['email']); ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Cadastrado em</dt>
                    <dd><?php echo e(formatar_datahora((string) $usuario['criado_em'])); ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Trilhas iniciadas</dt>
                    <dd><?php echo (int) $usuario['trilhas_iniciadas']; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Atividades concluídas</dt>
                    <dd><?php echo (int) $usuario['atividades_concluidas']; ?></dd>
                </div>
            </dl>
        </article>

        <p class="crud-detalhe__voltar">
            <a class="btn btn-ghost" href="index.php?pagina=gerenciar-usuarios"><span aria-hidden="true">&larr;</span> Voltar para a lista</a>
        </p>
    </section>
</main>

