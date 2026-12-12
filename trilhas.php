<?php
require __DIR__ . '/partials/guard.php';

$trilhas = $catalogo_trilhas ?? [];
$filtros = $catalogo_filtros ?? ['busca' => '', 'area' => 0, 'nivel' => ''];
$areas = $catalogo_areas ?? [];
$niveis = $catalogo_niveis ?? [];
$total_geral = $catalogo_total_geral ?? count($trilhas);

$tem_filtro = $filtros['busca'] !== '' || $filtros['area'] > 0 || $filtros['nivel'] !== '';
$quantidade = count($trilhas);
$rotulo_quantidade = $quantidade === 1 ? '1 trilha' : $quantidade . ' trilhas';
$rotulo_total = $total_geral === 1 ? '1 trilha' : $total_geral . ' trilhas';
?>
<main id="conteudo" class="conteudo" tabindex="-1" data-pagina-trilhas>
    <section class="container trilhas-pagina" aria-labelledby="titulo-trilhas">
        <div class="pagina-cabecalho">
            <div>
                <p class="etiqueta">
                    <span class="etiqueta__ponto" aria-hidden="true"></span>
                    Catálogo de trilhas
                </p>
                <h1 id="titulo-trilhas">Trilhas de aprendizagem</h1>
                <p>
                    Escolha uma trilha para seguir uma sequência organizada de atividades.
                    Você pode conhecer os detalhes antes de começar.
                </p>
            </div>
            <span class="contagem" aria-label="<?php echo e($rotulo_total); ?> no catálogo"><?php echo e($rotulo_total); ?></span>
        </div>

        <form class="card trilhas-filtros" method="get" action="index.php" role="search" aria-labelledby="titulo-filtros">
            <h2 class="trilhas-filtros__titulo" id="titulo-filtros">Filtrar trilhas</h2>
            <input type="hidden" name="pagina" value="trilhas">

            <div class="trilhas-filtros__campos">
                <div class="campo">
                    <label class="campo__label" for="filtro-busca">Buscar</label>
                    <input class="campo__controle" id="filtro-busca" name="busca" type="search"
                           value="<?php echo e($filtros['busca']); ?>" maxlength="80"
                           placeholder="Nome, área ou tema">
                </div>

                <div class="campo">
                    <label class="campo__label" for="filtro-area">Área</label>
                    <select class="campo__controle" id="filtro-area" name="area">
                        <option value="">Todas as áreas</option>
                        <?php foreach ($areas as $id_area => $nome_area): ?>
                            <option value="<?php echo (int) $id_area; ?>"<?php if ((int) $filtros['area'] === (int) $id_area) echo ' selected'; ?>>
                                <?php echo e($nome_area); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label class="campo__label" for="filtro-nivel">Nível</label>
                    <select class="campo__controle" id="filtro-nivel" name="nivel">
                        <option value="">Todos os níveis</option>
                        <?php foreach ($niveis as $chave_nivel => $rotulo_nivel): ?>
                            <option value="<?php echo e($chave_nivel); ?>"<?php if ($filtros['nivel'] === $chave_nivel) echo ' selected'; ?>>
                                <?php echo e($rotulo_nivel); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="trilhas-filtros__acoes">
                <button class="btn btn-primary" type="submit">Filtrar trilhas</button>
                <?php if ($tem_filtro): ?>
                    <a class="btn btn-ghost" href="index.php?pagina=trilhas">Limpar filtros</a>
                <?php endif; ?>
            </div>
        </form>

        <p class="trilhas-resultado" role="status" aria-live="polite">
            <strong><?php echo e($rotulo_quantidade); ?></strong>
            <?php if ($tem_filtro): ?>
                <?php echo $quantidade === 1 ? 'encontrada' : 'encontradas'; ?> com os filtros aplicados.
            <?php else: ?>
                <?php echo $quantidade === 1 ? 'disponível' : 'disponíveis'; ?>.
            <?php endif; ?>
        </p>

        <?php if ($trilhas === []): ?>
            <div class="card trilhas-vazio">
                <span class="trilhas-vazio__icone" aria-hidden="true">&#9906;</span>
                <h2>Nenhuma trilha disponível no momento.</h2>
                <?php if ($tem_filtro): ?>
                    <p>Não encontramos trilhas com essa combinação de busca, área e nível. Ajuste os filtros ou veja o catálogo completo.</p>
                    <a class="btn btn-primary" href="index.php?pagina=trilhas">Limpar filtros e ver todas</a>
                <?php else: ?>
                    <p>Assim que novas trilhas forem publicadas, elas aparecerão aqui. Enquanto isso, explore as áreas da tecnologia.</p>
                    <a class="btn btn-primary" href="index.php?pagina=areas">Explorar áreas</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="trilhas-grade">
                <?php foreach ($trilhas as $trilha): ?>
                    <?php
                    $progresso = calcular_progresso_atividades($trilha);
                    $iniciada = !empty($trilha['iniciada']);
                    $concluida = $iniciada && $progresso['percentual'] === 100;
                    $total_atividades = count($trilha['atividades']);
                    $id_titulo = 'trilha-card-' . (int) $trilha['id'];
                    $id_progresso = 'trilha-progresso-' . (int) $trilha['id'];
                    ?>
                    <article class="card trilha-card" aria-labelledby="<?php echo $id_titulo; ?>">
                        <div class="trilha-card__topo">
                            <span class="trilha-card__icone" aria-hidden="true"><?php echo e($trilha['icone']); ?></span>
                            <div class="trilha-card__selos">
                                <span class="badge <?php echo e(classe_nivel_trilha((string) $trilha['nivel_chave'])); ?>">
                                    <?php echo e($trilha['nivel']); ?>
                                </span>
                                <?php if ($concluida): ?>
                                    <span class="badge badge--sucesso">Concluída</span>
                                <?php elseif ($iniciada): ?>
                                    <span class="badge badge--iniciada">Iniciada</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <p class="trilha-card__area"><?php echo e($trilha['area_nome']); ?></p>
                        <h2 id="<?php echo $id_titulo; ?>"><?php echo e($trilha['nome']); ?></h2>
                        <p class="trilha-card__descricao"><?php echo e($trilha['descricao']); ?></p>

                        <ul class="trilha-card__tags" aria-label="Temas da trilha <?php echo e($trilha['nome']); ?>">
                            <?php foreach ($trilha['tags'] as $tag): ?>
                                <li><?php echo e($tag); ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <dl class="trilha-card__detalhes">
                            <div>
                                <dt>Duração</dt>
                                <dd><?php echo e($trilha['duracao']); ?></dd>
                            </div>
                            <div>
                                <dt>Atividades</dt>
                                <dd><?php echo $total_atividades; ?></dd>
                            </div>
                        </dl>

                        <?php if ($iniciada): ?>
                            <div class="trilha-card__progresso">
                                <div class="trilha-card__progresso-texto">
                                    <span>Seu progresso</span>
                                    <strong><?php echo $progresso['concluidas'] . ' de ' . $progresso['total']; ?></strong>
                                </div>
                                <div class="barra-progresso" id="<?php echo $id_progresso; ?>" role="progressbar"
                                     aria-label="Progresso da trilha <?php echo e($trilha['nome']); ?>"
                                     aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $progresso['percentual']; ?>"
                                     aria-valuetext="<?php echo $progresso['concluidas'] . ' de ' . $progresso['total'] . ' atividades concluídas'; ?>">
                                    <span class="barra-progresso__preenchimento" style="width: <?php echo $progresso['percentual']; ?>%"></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <a class="btn btn-outline trilha-card__acao"
                           href="index.php?pagina=trilha&amp;id=<?php echo (int) $trilha['id']; ?>">
                            Ver detalhes<span class="visualmente-oculto"> da trilha <?php echo e($trilha['nome']); ?></span>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <aside class="dica-prototipo" aria-labelledby="dica-trilhas">
            <h2 id="dica-trilhas">Como funciona</h2>
            <p>
                Abra uma trilha para conhecer a sequência de atividades. Ao iniciar, seu progresso
                fica salvo na sua conta e aparece no painel.
            </p>
        </aside>
    </section>
</main>
