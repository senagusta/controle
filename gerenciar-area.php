<?php
require __DIR__ . '/partials/guard.php';

$area = $crud_item ?? null;
$vinculos = $crud_vinculos ?? ['trilhas' => 0, 'atividades' => 0];

if ($area === null) {
    return;
}
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container crud-pagina" aria-labelledby="titulo-crud">
        <a class="link-voltar" href="index.php?pagina=gerenciar-areas"><span aria-hidden="true">&larr;</span> Voltar para áreas</a>

        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Detalhes da área
                </p>
                <h1 id="titulo-crud"><?php echo e($area['nome']); ?></h1>
                <p><?php echo e($area['resumo']); ?></p>
            </div>
            <a class="btn btn-primary" href="index.php?pagina=gerenciar-area-form&amp;id=<?php echo (int) $area['id']; ?>">Editar área</a>
        </div>

        <article class="card crud-detalhe" aria-labelledby="titulo-atributos">
            <h2 id="titulo-atributos">Atributos da área</h2>
            <dl class="crud-detalhe__atributos">
                <div class="crud-detalhe__atributo">
                    <dt>ID</dt>
                    <dd><?php echo (int) $area['id']; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Nome</dt>
                    <dd><?php echo e($area['nome']); ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Resumo</dt>
                    <dd><?php echo e($area['resumo']); ?></dd>
                </div>
                <div class="crud-detalhe__atributo crud-detalhe__atributo--largo">
                    <dt>Descrição</dt>
                    <dd class="crud-detalhe__texto">
                        <?php foreach ($area['paragrafos'] as $paragrafo): ?>
                            <p><?php echo e($paragrafo); ?></p>
                        <?php endforeach; ?>
                    </dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Ícone</dt>
                    <dd><?php echo e($area['icone']); ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Selo (badge)</dt>
                    <dd><?php echo e($area['badge']); ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Classe do selo</dt>
                    <dd><code><?php echo e($area['classe_badge']); ?></code></dd>
                </div>
                <div class="crud-detalhe__atributo crud-detalhe__atributo--largo">
                    <dt>Aprendizados</dt>
                    <dd>
                        <?php if ($area['aprendizados'] === []): ?>
                            &mdash;
                        <?php else: ?>
                            <ul class="lista-check">
                                <?php foreach ($area['aprendizados'] as $aprendizado): ?>
                                    <li><span class="lista-check__icone" aria-hidden="true">&#10003;</span><?php echo e($aprendizado); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Tópicos</dt>
                    <dd><?php echo $area['topicos'] === [] ? '&mdash;' : e(implode(', ', $area['topicos'])); ?></dd>
                </div>
                <?php if (!empty($area['criado_em'])): ?>
                    <div class="crud-detalhe__atributo">
                        <dt>Cadastrada em</dt>
                        <dd><?php echo e(formatar_datahora((string) $area['criado_em'])); ?></dd>
                    </div>
                <?php endif; ?>
                <div class="crud-detalhe__atributo">
                    <dt>Trilhas vinculadas</dt>
                    <dd><?php echo (int) $vinculos['trilhas']; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Atividades vinculadas</dt>
                    <dd><?php echo (int) $vinculos['atividades']; ?></dd>
                </div>
            </dl>
        </article>

        <p class="crud-detalhe__voltar">
            <a class="btn btn-ghost" href="index.php?pagina=gerenciar-areas"><span aria-hidden="true">&larr;</span> Voltar para a lista</a>
        </p>
    </section>
</main>

