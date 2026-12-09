<?php
$area = $area_atual ?? null;

if ($area === null) {
    return;
}
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="container area-detalhe" aria-labelledby="titulo-area">
        <a class="link-voltar" href="index.php?pagina=areas"><span aria-hidden="true">&larr;</span> Voltar para áreas</a>

        <div class="area-detalhe__cabecalho">
            <span class="area-detalhe__icone" aria-hidden="true"><?php echo $area['icone']; ?></span>
            <div>
                <span class="badge <?php echo $area['classe_badge']; ?>"><?php echo $area['badge']; ?></span>
                <h1 id="titulo-area"><?php echo $area['nome']; ?></h1>
                <p class="area-detalhe__resumo"><?php echo $area['descricao']; ?></p>
            </div>
        </div>

        <div class="area-detalhe__conteudo">
            <article class="card area-detalhe__texto" aria-labelledby="sobre-area">
                <h2 id="sobre-area">Sobre esta área</h2>
                <?php foreach ($area['paragrafos'] as $paragrafo): ?>
                    <p><?php echo $paragrafo; ?></p>
                <?php endforeach; ?>
            </article>

            <aside class="card area-detalhe__lateral" aria-labelledby="aprendizados-area">
                <h2 id="aprendizados-area">O que você vai aprender</h2>
                <ul class="lista-check">
                    <?php foreach ($area['aprendizados'] as $aprendizado): ?>
                        <li><span class="lista-check__icone" aria-hidden="true">&#10003;</span><?php echo $aprendizado; ?></li>
                    <?php endforeach; ?>
                </ul>

                <div class="area-detalhe__acao">
                    <p>As trilhas desta área ficam disponíveis depois que você entra.</p>
                    <a class="btn btn-primary" href="index.php?pagina=login">Entrar para ver trilhas</a>
                    <a class="btn btn-outline" href="index.php?pagina=cadastro">Criar conta</a>
                </div>
            </aside>
        </div>

        <p class="area-detalhe__voltar">
            <a class="btn btn-ghost" href="index.php?pagina=areas"><span aria-hidden="true">&larr;</span> Explorar outras áreas</a>
        </p>
    </section>
</main>
