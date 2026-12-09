<?php
// Protótipo: usa os mesmos dados fictícios do catálogo (app/areas.php).
$ids_destaque = [1, 3, 4];
$areas_destaque = array_values(array_filter(areas_exemplo(), function (array $area) use ($ids_destaque): bool {
    return in_array($area['id'], $ids_destaque, true);
}));
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="hero container" aria-labelledby="titulo-principal">
        <div class="hero__conteudo">
            <p class="etiqueta">
                <span class="etiqueta__ponto" aria-hidden="true"></span>
                Seu primeiro passo na tecnologia
            </p>
            <h1 id="titulo-principal">Bem-vindo ao TechPath</h1>
            <p class="hero__descricao">
                Descubra áreas da tecnologia, escolha uma trilha e acompanhe cada conquista.
                Tudo em pequenos passos, do seu jeito.
            </p>
            <div class="hero__acoes">
                <a class="btn btn-primary" href="index.php?pagina=cadastro">Criar conta</a>
                <a class="btn btn-outline" href="index.php?pagina=login">Entrar</a>
                <a class="btn btn-ghost" href="index.php?pagina=areas" data-rolar-para="areas-destaque">Explorar áreas</a>
            </div>
            <p class="hero__ajuda">Não precisa saber programar para começar.</p>
        </div>
    </section>

    <section class="secao container" aria-labelledby="titulo-numeros">
        <div class="secao__cabecalho">
            <h2 id="titulo-numeros">Um caminho simples para começar</h2>
            <p>Cada etapa mostra o que fazer agora e o que você já concluiu.</p>
        </div>
        <div class="grade grade-3">
            <article class="card metrica">
                <span class="metrica__icone" aria-hidden="true">&#9678;</span>
                <div>
                    <strong class="metrica__numero" data-contador="6">6</strong>
                    <h3>Áreas para explorar</h3>
                    <p>Conheça diferentes caminhos antes de escolher.</p>
                </div>
            </article>
            <article class="card metrica">
                <span class="metrica__icone" aria-hidden="true">&#9776;</span>
                <div>
                    <strong class="metrica__numero" data-contador="12">12</strong>
                    <h3>Trilhas guiadas</h3>
                    <p>Uma sequência clara, do primeiro passo ao projeto final.</p>
                </div>
            </article>
            <article class="card metrica">
                <span class="metrica__icone" aria-hidden="true">&#10003;</span>
                <div>
                    <strong class="metrica__numero" data-contador="40" data-sufixo="+">40+</strong>
                    <h3>Atividades passo a passo</h3>
                    <p>Marque o que terminou e veja seu progresso crescer.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="secao container" id="areas-destaque" aria-labelledby="titulo-areas">
        <div class="secao__cabecalho">
            <h2 id="titulo-areas" tabindex="-1">Áreas em destaque</h2>
            <p>
                Alguns caminhos que você pode conhecer primeiro.
                <a href="index.php?pagina=areas">Ver catálogo completo</a>
            </p>
        </div>

        <div class="areas-previa" data-areas-previa aria-live="polite">
            <p class="areas-previa__dica" data-areas-previa-dica>
                Passe o mouse ou navegue com Tab para ver os tópicos de cada área.
            </p>
            <div class="areas-previa__conteudo" data-areas-previa-conteudo hidden>
                <strong data-areas-previa-nome></strong>
                <ul class="area-card__tags" data-areas-previa-topicos></ul>
            </div>
        </div>

        <div class="grade grade-3">
            <?php foreach ($areas_destaque as $area): ?>
                <article class="card area-card" data-area-card
                         data-area-nome="<?php echo $area['nome']; ?>"
                         data-area-topicos="<?php echo implode('|', $area['topicos']); ?>">
                    <div class="area-card__topo">
                        <span class="area-card__icone" aria-hidden="true"><?php echo $area['icone']; ?></span>
                        <span class="badge <?php echo $area['classe_badge']; ?>"><?php echo $area['badge']; ?></span>
                    </div>
                    <h3><?php echo $area['nome']; ?></h3>
                    <p><?php echo $area['descricao']; ?></p>
                    <a class="btn btn-outline btn-sm area-card__acao" href="index.php?pagina=area&amp;id=<?php echo $area['id']; ?>">
                        Conhecer área<span class="visualmente-oculto"> de <?php echo $area['nome']; ?></span>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="secao container" aria-labelledby="titulo-comeco">
        <div class="chamada">
            <div>
                <h2 id="titulo-comeco">Pronto para começar?</h2>
                <p>Crie sua conta e escolha por onde quer dar o primeiro passo.</p>
            </div>
            <a class="btn btn-primary" href="index.php?pagina=cadastro">Criar conta</a>
        </div>
    </section>
</main>
