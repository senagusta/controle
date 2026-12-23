<?php
require __DIR__ . '/partials/guard.php';

$trilha = $crud_item ?? null;
$vinculos = $crud_vinculos ?? ['atividades' => 0, 'iniciadas' => 0, 'conclusoes' => 0];

if ($trilha === null) {
    return;
}

$nivel = (string) $trilha['nivel'];
$paragrafos = texto_em_lista((string) $trilha['descricao']);
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container crud-pagina" aria-labelledby="titulo-crud">
        <a class="link-voltar" href="index.php?pagina=gerenciar-trilhas"><span aria-hidden="true">&larr;</span> Voltar para trilhas</a>

        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Detalhes da trilha
                </p>
                <h1 id="titulo-crud"><?php echo e($trilha['nome']); ?></h1>
                <p>Trilha da área <?php echo e($trilha['area_nome']); ?></p>
            </div>
            <a class="btn btn-primary" href="index.php?pagina=gerenciar-trilha-form&amp;id=<?php echo (int) $trilha['id']; ?>">Editar trilha</a>
        </div>

        <article class="card crud-detalhe" aria-labelledby="titulo-atributos">
            <h2 id="titulo-atributos">Atributos da trilha</h2>
            <dl class="crud-detalhe__atributos">
                <div class="crud-detalhe__atributo">
                    <dt>ID</dt>
                    <dd><?php echo (int) $trilha['id']; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Área pai</dt>
                    <dd>
                        <a href="index.php?pagina=gerenciar-area&amp;id=<?php echo (int) $trilha['area_id']; ?>"><?php echo e($trilha['area_nome']); ?></a>
                    </dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Nome</dt>
                    <dd><?php echo e($trilha['nome']); ?></dd>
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
                <div class="crud-detalhe__atributo">
                    <dt>Nível</dt>
                    <dd><span class="badge <?php echo e(classe_nivel_trilha($nivel)); ?>"><?php echo e(rotulo_nivel_trilha($nivel)); ?></span></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Duração</dt>
                    <dd><?php echo (string) $trilha['duracao'] !== '' ? e($trilha['duracao']) : '&mdash;'; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Ícone</dt>
                    <dd><?php echo (string) $trilha['icone'] !== '' ? e($trilha['icone']) : '&mdash;'; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Tags</dt>
                    <dd><?php echo (string) $trilha['tags'] !== '' ? e($trilha['tags']) : '&mdash;'; ?></dd>
                </div>
                <?php if (!empty($trilha['criado_em'])): ?>
                    <div class="crud-detalhe__atributo">
                        <dt>Cadastrada em</dt>
                        <dd><?php echo e(formatar_datahora((string) $trilha['criado_em'])); ?></dd>
                    </div>
                <?php endif; ?>
                <div class="crud-detalhe__atributo">
                    <dt>Atividades vinculadas</dt>
                    <dd><?php echo (int) $vinculos['atividades']; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Estudantes que iniciaram</dt>
                    <dd><?php echo (int) $vinculos['iniciadas']; ?></dd>
                </div>
                <div class="crud-detalhe__atributo">
                    <dt>Conclusões registradas</dt>
                    <dd><?php echo (int) $vinculos['conclusoes']; ?></dd>
                </div>
            </dl>
        </article>

        <p class="crud-detalhe__voltar">
            <a class="btn btn-ghost" href="index.php?pagina=gerenciar-trilhas"><span aria-hidden="true">&larr;</span> Voltar para a lista</a>
        </p>
    </section>
</main>

