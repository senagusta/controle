<?php
require __DIR__ . '/partials/guard.php';

$trilha = $trilha_detalhe ?? null;

if ($trilha === null) {
    return;
}

$atividades = $trilha['atividades'];
$total_atividades = count($atividades);
$progresso = calcular_progresso_atividades($trilha);
$proxima = proxima_atividade_pendente($trilha);
$iniciada = !empty($trilha['iniciada']);
$concluida = $iniciada && $progresso['percentual'] === 100 && $total_atividades > 0;
$id_progresso = 'progresso-detalhe-' . (int) $trilha['id'];
?>
<main id="conteudo" class="conteudo" tabindex="-1" data-pagina-trilha>
    <section class="container trilha-detalhe" aria-labelledby="titulo-trilha">
        <a class="link-voltar" href="index.php?pagina=trilhas"><span aria-hidden="true">&larr;</span> Voltar para trilhas</a>

        <header class="trilha-detalhe__cabecalho">
            <span class="trilha-detalhe__icone" aria-hidden="true"><?php echo e($trilha['icone']); ?></span>
            <div class="trilha-detalhe__identificacao">
                <div class="trilha-detalhe__meta">
                    <a class="trilha-detalhe__area" href="index.php?pagina=area&amp;id=<?php echo (int) $trilha['area_id']; ?>">
                        <?php echo e($trilha['area_nome']); ?>
                    </a>
                    <span class="badge <?php echo e(classe_nivel_trilha((string) $trilha['nivel_chave'])); ?>">
                        <?php echo e($trilha['nivel']); ?>
                    </span>
                    <?php if ($concluida): ?>
                        <span class="badge badge--sucesso">Concluída</span>
                    <?php elseif ($iniciada): ?>
                        <span class="badge badge--iniciada">Iniciada</span>
                    <?php else: ?>
                        <span class="badge badge--neutro">Não iniciada</span>
                    <?php endif; ?>
                </div>

                <h1 id="titulo-trilha"><?php echo e($trilha['nome']); ?></h1>
                <p class="trilha-detalhe__resumo"><?php echo e($trilha['descricao']); ?></p>

                <dl class="trilha-detalhe__dados">
                    <div>
                        <dt>Duração</dt>
                        <dd><?php echo e($trilha['duracao']); ?></dd>
                    </div>
                    <div>
                        <dt>Atividades</dt>
                        <dd><?php echo $total_atividades; ?> etapas</dd>
                    </div>
                    <div>
                        <dt>Área</dt>
                        <dd><?php echo e($trilha['area_nome']); ?></dd>
                    </div>
                </dl>
            </div>
        </header>

        <div class="trilha-detalhe__conteudo">
            <section class="card trilha-sequencia" aria-labelledby="titulo-sequencia">
                <div class="trilha-sequencia__cabecalho">
                    <div>
                        <h2 id="titulo-sequencia">Sequência de atividades</h2>
                        <p>Siga as etapas na ordem para construir seu aprendizado.</p>
                    </div>
                    <span class="contagem"><?php echo $total_atividades === 1 ? '1 etapa' : $total_atividades . ' etapas'; ?></span>
                </div>

                <?php if ($atividades === []): ?>
                    <p class="trilha-sequencia__vazio">Esta trilha ainda não possui atividades.</p>
                <?php else: ?>
                    <ol class="trilha-atividades">
                        <?php foreach ($atividades as $atividade): ?>
                            <?php
                            $feita = !empty($atividade['concluida']);
                            $eh_proxima = $iniciada && !$concluida && $proxima !== null
                                && (int) $proxima['id'] === (int) $atividade['id'];
                            $classe_item = 'trilha-atividade';

                            if ($feita) {
                                $classe_item .= ' trilha-atividade--concluida';
                            } elseif ($eh_proxima) {
                                $classe_item .= ' trilha-atividade--proxima';
                            }
                            ?>
                            <li class="<?php echo $classe_item; ?>">
                                <span class="trilha-atividade__numero" aria-hidden="true"><?php echo (int) $atividade['posicao']; ?></span>
                                <div class="trilha-atividade__conteudo">
                                    <h3 class="trilha-atividade__titulo">
                                        <span class="visualmente-oculto">Atividade <?php echo (int) $atividade['posicao']; ?>: </span>
                                        <?php echo e($atividade['titulo']); ?>
                                    </h3>
                                    <p class="trilha-atividade__descricao"><?php echo e($atividade['descricao']); ?></p>
                                </div>
                                <span class="trilha-atividade__estado<?php
                                    echo $feita ? ' trilha-atividade__estado--concluida' : ($eh_proxima ? ' trilha-atividade__estado--proxima' : '');
                                ?>">
                                    <?php if ($feita): ?>
                                        <span aria-hidden="true">&#10003;</span> Concluída
                                    <?php elseif ($eh_proxima): ?>
                                        Próxima
                                    <?php else: ?>
                                        Pendente
                                    <?php endif; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </section>

            <aside class="card trilha-detalhe__lateral" aria-labelledby="titulo-acompanhamento">
                <h2 id="titulo-acompanhamento">Seu acompanhamento</h2>

                <?php if ($iniciada && $total_atividades > 0): ?>
                    <div class="trilha-detalhe__progresso">
                        <div class="trilha-detalhe__progresso-texto">
                            <span>Progresso da trilha</span>
                            <strong><?php echo $progresso['concluidas'] . ' de ' . $progresso['total']; ?></strong>
                        </div>
                        <div class="barra-progresso" id="<?php echo $id_progresso; ?>" role="progressbar"
                             aria-label="Progresso da trilha <?php echo e($trilha['nome']); ?>"
                             aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $progresso['percentual']; ?>"
                             aria-valuetext="<?php echo $progresso['concluidas'] . ' de ' . $progresso['total'] . ' atividades concluídas'; ?>">
                            <span class="barra-progresso__preenchimento" style="width: <?php echo $progresso['percentual']; ?>%"></span>
                        </div>
                        <p class="trilha-detalhe__percentual"><?php echo $progresso['percentual']; ?>% concluído</p>
                    </div>

                    <?php if ($proxima !== null): ?>
                        <div class="trilha-detalhe__proxima">
                            <span class="trilha-detalhe__proxima-rotulo">Próxima atividade</span>
                            <strong><?php echo (int) $proxima['posicao'] . '. ' . e($proxima['titulo']); ?></strong>
                        </div>
                    <?php else: ?>
                        <div class="trilha-detalhe__proxima trilha-detalhe__proxima--concluida">
                            <span class="trilha-detalhe__proxima-rotulo">Trilha concluída!</span>
                            <strong>Você concluiu todas as atividades.</strong>
                        </div>
                    <?php endif; ?>
                <?php elseif ($iniciada): ?>
                    <p class="trilha-detalhe__aviso">
                        Esta trilha ainda não possui atividades disponíveis. Volte em breve para continuar.
                    </p>
                <?php else: ?>
                    <p class="trilha-detalhe__aviso">
                        Você ainda não iniciou esta trilha. Ao começar, seu progresso e a próxima atividade aparecem aqui.
                    </p>
                <?php endif; ?>

                <div class="trilha-detalhe__acoes">
                    <?php if ($iniciada): ?>
                        <a class="btn btn-primary" href="index.php?pagina=atividades&amp;trilha_id=<?php echo (int) $trilha['id']; ?>">
                            <?php echo $concluida ? 'Ver atividades' : 'Continuar atividades'; ?>
                            <span class="visualmente-oculto"> da trilha <?php echo e($trilha['nome']); ?></span>
                        </a>
                    <?php else: ?>
                        <form method="post" action="index.php?pagina=trilha&amp;id=<?php echo (int) $trilha['id']; ?>">
                            <?php echo csrf_campo(); ?>
                            <input type="hidden" name="acao" value="iniciar_trilha">
                            <input type="hidden" name="trilha_id" value="<?php echo (int) $trilha['id']; ?>">
                            <button class="btn btn-primary" type="submit">
                                Iniciar trilha<span class="visualmente-oculto"> <?php echo e($trilha['nome']); ?></span>
                            </button>
                        </form>
                    <?php endif; ?>

                    <a class="btn btn-outline" href="index.php?pagina=trilhas">Voltar para trilhas</a>
                </div>
            </aside>
        </div>

        <aside class="dica-prototipo" aria-labelledby="dica-trilha">
            <h2 id="dica-trilha">Seu progresso fica salvo</h2>
            <p>
                Ao iniciar a trilha, você pode acessar as atividades e marcar cada uma como concluída.
                O progresso fica guardado na sua conta e aparece no painel.
            </p>
        </aside>
    </section>
</main>
