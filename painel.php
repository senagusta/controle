<?php
require __DIR__ . '/partials/guard.php';

$trilhas = $painel_trilhas ?? null;

if ($trilhas === null) {
    return;
}

$resumo = resumo_trilhas_iniciadas($trilhas);
$nome_estudante = $usuario_nome ?? 'Estudante';
?>
<main id="conteudo" class="conteudo" tabindex="-1" data-pagina-painel>
    <section class="container painel-pagina" aria-labelledby="titulo-painel">
        <header class="painel-cabecalho">
            <p class="etiqueta">
                <span class="etiqueta__ponto" aria-hidden="true"></span>
                Sua jornada
            </p>
            <h1 id="titulo-painel">Meu painel</h1>
            <p class="painel-cabecalho__descricao">
                Olá, <?php echo e($nome_estudante); ?>! Acompanhe suas trilhas e veja qual é o próximo passo.
            </p>
        </header>

        <?php if ($trilhas === []): ?>
            <div class="card painel-vazio">
                <span class="painel-vazio__icone" aria-hidden="true">&#9678;</span>
                <h2>Você ainda não iniciou nenhuma trilha.</h2>
                <p>Explore as trilhas disponíveis e escolha por onde começar. Seu progresso aparecerá aqui.</p>
                <div class="painel-vazio__acoes">
                    <a class="btn btn-primary" href="index.php?pagina=trilhas">Explorar trilhas</a>
                    <a class="btn btn-outline" href="index.php?pagina=areas">Ver áreas</a>
                </div>
            </div>
        <?php else: ?>
            <ul class="painel-resumo" aria-label="Resumo do seu progresso">
                <li class="painel-resumo__item">
                    <strong class="painel-resumo__numero"><?php echo $resumo['trilhas']; ?></strong>
                    <span class="painel-resumo__rotulo">Trilhas iniciadas</span>
                </li>
                <li class="painel-resumo__item">
                    <strong class="painel-resumo__numero"><?php echo $resumo['concluidas']; ?></strong>
                    <span class="painel-resumo__rotulo">Atividades concluídas</span>
                </li>
                <li class="painel-resumo__item">
                    <strong class="painel-resumo__numero"><?php echo $resumo['pendentes']; ?></strong>
                    <span class="painel-resumo__rotulo">Atividades pendentes</span>
                </li>
            </ul>

            <div class="painel-trilhas">
                <?php foreach ($trilhas as $trilha): ?>
                    <?php
                    $progresso = calcular_progresso_atividades($trilha);
                    $proxima = proxima_atividade_pendente($trilha);
                    $concluida = $progresso['percentual'] === 100;
                    $id_titulo = 'trilha-painel-' . (int) $trilha['id'];
                    $id_progresso = 'progresso-painel-' . (int) $trilha['id'];
                    ?>
                    <article class="card painel-trilha<?php if ($concluida) echo ' painel-trilha--concluida'; ?>"
                             aria-labelledby="<?php echo $id_titulo; ?>">
                        <header class="painel-trilha__cabecalho">
                            <div>
                                <p class="painel-trilha__area"><?php echo e($trilha['area_nome']); ?></p>
                                <h2 id="<?php echo $id_titulo; ?>"><?php echo e($trilha['nome']); ?></h2>
                            </div>
                            <span class="badge"><?php echo e($trilha['nivel']); ?></span>
                        </header>

                        <p class="painel-trilha__contagens">
                            <strong><?php echo $progresso['concluidas']; ?></strong>
                            <?php echo $progresso['concluidas'] === 1 ? 'concluída' : 'concluídas'; ?>
                            <span aria-hidden="true">&bull;</span>
                            <strong><?php echo $progresso['pendentes']; ?></strong>
                            <?php echo $progresso['pendentes'] === 1 ? 'pendente' : 'pendentes'; ?>
                            <span class="painel-trilha__total">de <?php echo $progresso['total']; ?></span>
                        </p>

                        <div class="painel-trilha__barra">
                            <div class="barra-progresso" role="progressbar" id="<?php echo $id_progresso; ?>"
                                 aria-label="Progresso da trilha <?php echo e($trilha['nome']); ?>"
                                 aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $progresso['percentual']; ?>"
                                 aria-valuetext="<?php echo $progresso['concluidas'] . ' de ' . $progresso['total'] . ' atividades concluídas'; ?>">
                                <span class="barra-progresso__preenchimento" style="width: <?php echo $progresso['percentual']; ?>%"></span>
                            </div>
                            <p class="painel-trilha__percentual"><?php echo $progresso['percentual']; ?>% concluído</p>
                        </div>

                        <div class="painel-trilha__proxima<?php if ($proxima === null) echo ' painel-trilha__proxima--concluida'; ?>">
                            <?php if ($proxima !== null): ?>
                                <span class="painel-trilha__proxima-rotulo">Próxima atividade</span>
                                <strong class="painel-trilha__proxima-titulo">
                                    <?php echo (int) $proxima['posicao'] . '. ' . e($proxima['titulo']); ?>
                                </strong>
                            <?php else: ?>
                                <span class="painel-trilha__proxima-rotulo">Trilha concluída!</span>
                                <strong class="painel-trilha__proxima-titulo">Você concluiu todas as atividades.</strong>
                            <?php endif; ?>
                        </div>

                        <a class="btn btn-outline painel-trilha__acao"
                           href="index.php?pagina=atividades&amp;trilha_id=<?php echo (int) $trilha['id']; ?>">
                            <?php echo $concluida ? 'Ver atividades' : 'Continuar atividades'; ?>
                            <span class="visualmente-oculto"> da trilha <?php echo e($trilha['nome']); ?></span>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="painel-acoes">
                <a class="btn btn-primary" href="index.php?pagina=trilhas">Explorar trilhas</a>
                <a class="btn btn-ghost" href="index.php?pagina=areas">Ver áreas</a>
            </div>
        <?php endif; ?>
    </section>
</main>
