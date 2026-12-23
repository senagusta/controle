<?php
require __DIR__ . '/partials/guard.php';

$atividade = $crud_item ?? null;
$vinculos = $crud_vinculos ?? ['conclusoes' => 0];

if ($atividade === null) {
    return;
}

$paragrafos = texto_em_lista((string) $atividade['descricao']);
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container crud-pagina" aria-labelledby="titulo-crud">
        <a class="link-voltar" href="index.php?pagina=gerenciar-atividades"><span aria-hidden="true">&larr;</span> Voltar para atividades</a>

        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Detalhes da atividade
                </p>
                <h1 id="titulo-crud"><?php echo e($atividade['titulo']); ?></h1>
                <p>Atividade <?php echo (int) $atividade['posicao']; ?> da trilha <?php echo e($atividade['trilha_nome']); ?></p>
            </div>
            <a class="btn btn-primary" href="index.php?pagina=gerenciar-atividade-form&amp;id=<?php echo (int) $atividade['id']; ?>">Editar atividade</a>
        </div>

        <article class="card crud-detalhe" aria-labelledby="titulo-atributos">
            <h2 id="titulo-atributos">Atributos da atividade</h2>
            <dl class="crud-detalhe__atributos">
                <div class="crud-detalhe__atributo">
                    <dt>ID</dt>
                    <dd><?php echo (int) $atividade['id']; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Trilha pai</dt>
                    <dd>
                        <a href="index.php?pagina=gerenciar-trilha&amp;id=<?php echo (int) $atividade['trilha_id']; ?>"><?php echo e($atividade['trilha_nome']); ?></a>
                    </dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Área</dt>
                    <dd><?php echo e($atividade['area_nome']); ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Posição</dt>
                    <dd><?php echo (int) $atividade['posicao']; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Título</dt>
                    <dd><?php echo e($atividade['titulo']); ?></dd>
                </div>
                <div class="crud-detalhe__atributo crud-detalhe__atributo--largo">
                    <dt>Descrição</dt>
                    <dd class="crud-detalhe__texto">
                        <?php if ($paragrafos === []): ?>
                            &mdash;
                        <?php else: ?>
                            <?php foreach ($paragrafos as $paragrafo): ?>
                                <p><?php echo e($paragrafo); ?></p>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </dd>
                </div>
                <?php if (!empty($atividade['criado_em'])): ?>
                    <div class="crud-detalhe__atributo">
                        <dt>Cadastrada em</dt>
                        <dd><?php echo e(formatar_datahora((string) $atividade['criado_em'])); ?></dd>
                    </div>
                <?php endif; ?>
                <div class="crud-detalhe__atributo">
                    <dt>Conclusões registradas</dt>
                    <dd><?php echo (int) $vinculos['conclusoes']; ?></dd>
                </div>
            </dl>
        </article>

        <p class="crud-detalhe__voltar">
            <a class="btn btn-ghost" href="index.php?pagina=gerenciar-atividades"><span aria-hidden="true">&larr;</span> Voltar para a lista</a>
        </p>
    </section>
</main>

