<?php
// Dados ilustrativos fornecidos por app/areas.php.
$areas = areas_exemplo();
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container" aria-labelledby="titulo-areas">
        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Catálogo de áreas
                </p>
                <h1 id="titulo-areas">Áreas da tecnologia</h1>
                <p>
                    Explore diferentes caminhos da tecnologia e descubra qual combina mais com você.
                    Você pode conhecer cada área antes de escolher uma trilha.
                </p>
            </div>
            <span class="contagem" aria-label="6 áreas disponíveis">6 áreas</span>
        </div>

        <div class="grade grade-3 areas-grade">
            <?php foreach ($areas as $area): ?>
                <article class="card area-card" id="area-<?php echo $area['id']; ?>" data-area-card
                         data-area-nome="<?php echo $area['nome']; ?>"
                         data-area-topicos="<?php echo implode('|', $area['topicos']); ?>">
                    <div class="area-card__topo">
                        <span class="area-card__icone" aria-hidden="true"><?php echo $area['icone']; ?></span>
                        <span class="badge <?php echo $area['classe_badge']; ?>"><?php echo $area['badge']; ?></span>
                    </div>

                    <h2><?php echo $area['nome']; ?></h2>
                    <p><?php echo $area['descricao']; ?></p>

                    <ul class="area-card__tags">
                        <?php foreach ($area['topicos'] as $topico): ?>
                            <li><?php echo $topico; ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <a class="btn btn-outline btn-sm area-card__acao" href="index.php?pagina=area&amp;id=<?php echo $area['id']; ?>">
                        Ver detalhes<span class="visualmente-oculto"> de <?php echo $area['nome']; ?></span>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
