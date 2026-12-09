<?php
$trilha = $atividades_trilha ?? null;

if ($trilha === null) {
    return;
}

$progresso = calcular_progresso_atividades($trilha);
$pendentes = atividades_pendentes($trilha);
$concluidas = atividades_concluidas($trilha);
?>
<main id="conteudo" class="conteudo" tabindex="-1" data-pagina-atividades
      data-total="<?php echo $progresso['total']; ?>"
      data-concluidas="<?php echo $progresso['concluidas']; ?>">
    <section class="container atividades-pagina" aria-labelledby="titulo-atividades">
        <a class="link-voltar" href="index.php?pagina=painel"><span aria-hidden="true">&larr;</span> Meu painel</a>

        <header class="atividades-cabecalho">
            <div class="atividades-cabecalho__meta">
                <a class="atividades-cabecalho__area" href="index.php?pagina=area&amp;id=<?php echo $trilha['area_id']; ?>"><?php echo $trilha['area_nome']; ?></a>
                <span class="badge"><?php echo $trilha['nivel']; ?></span>
            </div>
            <h1 id="titulo-atividades">Atividades: <?php echo $trilha['nome']; ?></h1>
            <p class="atividades-cabecalho__descricao"><?php echo $trilha['descricao']; ?></p>
        </header>

        <div class="progresso-card">
            <div class="progresso-card__topo">
                <span class="progresso-card__titulo" id="rotulo-progresso">Seu progresso</span>
                <span class="progresso-card__valor" data-progresso-texto><?php echo $progresso['concluidas'] . ' de ' . $progresso['total'] . ' concluídas (' . $progresso['percentual'] . '%)'; ?></span>
            </div>
            <div class="barra-progresso" role="progressbar" aria-labelledby="rotulo-progresso"
                 aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $progresso['percentual']; ?>"
                 aria-valuetext="<?php echo $progresso['concluidas'] . ' de ' . $progresso['total'] . ' atividades concluídas'; ?>"
                 data-barra-progresso>
                <span class="barra-progresso__preenchimento" style="width: <?php echo $progresso['percentual']; ?>%" data-barra-preenchimento></span>
            </div>
        </div>

        <div class="alerta alerta--sucesso" role="status" aria-live="polite" tabindex="-1" data-alerta-atividade hidden>
            <span class="alerta__icone" aria-hidden="true">&#10003;</span>
            <p data-alerta-atividade-texto>Ótimo! Atividade concluída.</p>
        </div>

        <div class="atividades-grade">
            <section class="atividades-secao" aria-labelledby="titulo-pendentes">
                <div class="atividades-secao__cabecalho">
                    <h2 id="titulo-pendentes">Pendentes</h2>
                    <span class="badge" data-contagem-pendentes
                          aria-label="<?php echo $progresso['pendentes'] . ' atividades pendentes'; ?>"><?php echo $progresso['pendentes']; ?></span>
                </div>

                <ul class="lista-atividades" id="lista-pendentes" data-lista-pendentes<?php if ($progresso['pendentes'] === 0) echo ' hidden'; ?>>
                    <?php foreach ($pendentes as $atividade): ?>
                        <li class="atividade-item" data-atividade
                            data-atividade-id="<?php echo $atividade['id']; ?>"
                            data-atividade-posicao="<?php echo $atividade['posicao']; ?>"
                            data-atividade-titulo="<?php echo $atividade['titulo']; ?>">
                            <div class="atividade-item__conteudo">
                                <span class="atividade-item__numero" aria-hidden="true"><?php echo $atividade['posicao']; ?></span>
                                <div>
                                    <h3 class="atividade-item__titulo"><?php echo $atividade['titulo']; ?></h3>
                                    <p class="atividade-item__descricao"><?php echo $atividade['descricao']; ?></p>
                                </div>
                            </div>

                            <form class="atividade-item__form" method="post" action="#" data-formulario-atividade>
                                <!-- Protótipo visual: o token CSRF será incluído quando o backend de F4 existir. -->
                                <input type="hidden" name="atividade_id" value="<?php echo $atividade['id']; ?>">
                                <button class="btn btn-primary btn-sm" type="submit">
                                    Marcar como concluída<span class="visualmente-oculto">: <?php echo $atividade['titulo']; ?></span>
                                </button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="atividades-vazio" data-pendentes-vazio<?php if ($progresso['pendentes'] > 0) echo ' hidden'; ?>>
                    Você concluiu todas as atividades desta trilha! Parabéns!
                </p>
            </section>

            <aside class="atividades-secao atividades-secao--concluidas" aria-labelledby="titulo-concluidas">
                <div class="atividades-secao__cabecalho">
                    <h2 id="titulo-concluidas">Concluídas</h2>
                    <span class="badge badge--sucesso" data-contagem-concluidas
                          aria-label="<?php echo $progresso['concluidas'] . ' atividades concluídas'; ?>"><?php echo $progresso['concluidas']; ?></span>
                </div>

                <ul class="lista-concluidas" id="lista-concluidas" data-lista-concluidas>
                    <?php foreach ($concluidas as $atividade): ?>
                        <li class="atividade-concluida" data-posicao="<?php echo $atividade['posicao']; ?>">
                            <span class="atividade-concluida__check" aria-hidden="true">&#10003;</span>
                            <span><span class="visualmente-oculto">Concluída: </span><?php echo $atividade['posicao'] . '. ' . $atividade['titulo']; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        </div>

        <aside class="dica-prototipo" aria-labelledby="dica-atividades">
            <h2 id="dica-atividades">Prévia do protótipo</h2>
            <p>
                Esta página simula uma conta logada com a trilha <strong>Desenvolvimento Web</strong> já iniciada.
                Ao marcar uma atividade, o progresso é atualizado apenas na tela e não fica salvo ao recarregar.
            </p>
        </aside>
    </section>
</main>
