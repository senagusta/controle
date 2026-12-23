<?php
require __DIR__ . '/partials/guard.php';
require __DIR__ . '/partials/campo-estado.php';

$erros = $crud_erros ?? [];
$valores = $crud_valores ?? [
    'id' => '0',
    'nome' => '',
    'resumo' => '',
    'descricao' => '',
    'icone' => '',
    'badge' => '',
    'classe_badge' => '',
    'aprendizados' => '',
    'topicos' => '',
];
$editando = (int) ($valores['id'] ?? 0) > 0;
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="formulario-pagina container" aria-labelledby="titulo-form-area">
        <div class="formulario-cabecalho">
            <a class="link-voltar" href="index.php?pagina=gerenciar-areas"><span aria-hidden="true">&larr;</span> Voltar para áreas</a>
            <h1 id="titulo-form-area"><?php echo $editando ? 'Editar área' : 'Nova Área'; ?></h1>
            <p><?php echo $editando ? 'Atualize as informações da área.' : 'Preencha as informações da nova área de tecnologia.'; ?></p>
        </div>

        <div class="cartao-formulario">
            <?php if (!empty($erros['geral'])): ?>
                <div class="alerta alerta--erro" role="alert" tabindex="-1">
                    <span class="alerta__icone" aria-hidden="true">!</span>
                    <p><?php echo e($erros['geral']); ?></p>
                </div>
            <?php endif; ?>

            <form class="formulario"
                  action="index.php?pagina=gerenciar-area-form<?php if ($editando) echo '&amp;id=' . (int) $valores['id']; ?>"
                  method="post" data-formulario-crud-area>
                <?php echo csrf_campo(); ?>
                <input type="hidden" name="acao" value="salvar_area">
                <input type="hidden" name="id" value="<?php echo (int) $valores['id']; ?>">

                <div class="campo">
                    <label class="campo__label" for="area-nome">Nome</label>
                    <input class="campo__controle" type="text" id="area-nome" name="nome"
                           value="<?php echo e($valores['nome'] ?? ''); ?>"
                           required minlength="3" maxlength="120"
                           <?php echo estado_campo($erros, 'nome', 'area-nome'); ?>>
                    <p class="campo__ajuda" id="area-nome-ajuda"<?php if (isset($erros['nome'])) echo ' hidden'; ?>>Nome da área exibido no catálogo (3 a 120 caracteres).</p>
                    <p class="campo__erro" id="area-nome-erro" aria-live="polite"<?php if (!isset($erros['nome'])) echo ' hidden'; ?>><?php echo e($erros['nome'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="area-resumo">Resumo</label>
                    <input class="campo__controle" type="text" id="area-resumo" name="resumo"
                           value="<?php echo e($valores['resumo'] ?? ''); ?>"
                           required minlength="5" maxlength="255"
                           <?php echo estado_campo($erros, 'resumo', 'area-resumo'); ?>>
                    <p class="campo__ajuda" id="area-resumo-ajuda"<?php if (isset($erros['resumo'])) echo ' hidden'; ?>>Frase curta apresentada nos cards (5 a 255 caracteres).</p>
                    <p class="campo__erro" id="area-resumo-erro" aria-live="polite"<?php if (!isset($erros['resumo'])) echo ' hidden'; ?>><?php echo e($erros['resumo'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="area-descricao">Descrição</label>
                    <textarea class="campo__controle campo__controle--area" id="area-descricao" name="descricao"
                              rows="5" required minlength="10" maxlength="5000"
                              <?php echo estado_campo($erros, 'descricao', 'area-descricao'); ?>><?php echo e($valores['descricao'] ?? ''); ?></textarea>
                    <p class="campo__ajuda" id="area-descricao-ajuda"<?php if (isset($erros['descricao'])) echo ' hidden'; ?>>Separe os parágrafos com uma linha em branco.</p>
                    <p class="campo__erro" id="area-descricao-erro" aria-live="polite"<?php if (!isset($erros['descricao'])) echo ' hidden'; ?>><?php echo e($erros['descricao'] ?? ''); ?></p>
                </div>

                <div class="formulario__linha">
                    <div class="campo">
                        <label class="campo__label" for="area-icone">Ícone</label>
                        <input class="campo__controle" type="text" id="area-icone" name="icone"
                               value="<?php echo e($valores['icone'] ?? ''); ?>" maxlength="20"
                               placeholder="Ex.: &lt;/&gt;"
                               <?php echo estado_campo($erros, 'icone', 'area-icone'); ?>>
                        <p class="campo__ajuda" id="area-icone-ajuda"<?php if (isset($erros['icone'])) echo ' hidden'; ?>>Símbolo ou emoji curto (até 20 caracteres).</p>
                        <p class="campo__erro" id="area-icone-erro" aria-live="polite"<?php if (!isset($erros['icone'])) echo ' hidden'; ?>><?php echo e($erros['icone'] ?? ''); ?></p>
                    </div>

                    <div class="campo">
                        <label class="campo__label" for="area-badge">Selo (badge)</label>
                        <input class="campo__controle" type="text" id="area-badge" name="badge"
                               value="<?php echo e($valores['badge'] ?? ''); ?>" maxlength="40"
                               <?php echo estado_campo($erros, 'badge', 'area-badge'); ?>>
                        <p class="campo__ajuda" id="area-badge-ajuda"<?php if (isset($erros['badge'])) echo ' hidden'; ?>>Texto do selo de destaque (até 40 caracteres).</p>
                        <p class="campo__erro" id="area-badge-erro" aria-live="polite"<?php if (!isset($erros['badge'])) echo ' hidden'; ?>><?php echo e($erros['badge'] ?? ''); ?></p>
                    </div>
                </div>

                <div class="campo">
                    <label class="campo__label" for="area-classe-badge">Classe do selo</label>
                    <input class="campo__controle" type="text" id="area-classe-badge" name="classe_badge"
                           value="<?php echo e($valores['classe_badge'] ?? ''); ?>" maxlength="40"
                           placeholder="Ex.: badge--azul"
                           <?php echo estado_campo($erros, 'classe_badge', 'area-classe-badge'); ?>>
                    <p class="campo__ajuda" id="area-classe-badge-ajuda"<?php if (isset($erros['classe_badge'])) echo ' hidden'; ?>>Apenas letras minúsculas, números, hífen ou sublinhado.</p>
                    <p class="campo__erro" id="area-classe-badge-erro" aria-live="polite"<?php if (!isset($erros['classe_badge'])) echo ' hidden'; ?>><?php echo e($erros['classe_badge'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="area-aprendizados">Aprendizados</label>
                    <textarea class="campo__controle campo__controle--area" id="area-aprendizados" name="aprendizados"
                              rows="5" maxlength="4000"
                              <?php echo estado_campo($erros, 'aprendizados', 'area-aprendizados'); ?>><?php echo e($valores['aprendizados'] ?? ''); ?></textarea>
                    <p class="campo__ajuda" id="area-aprendizados-ajuda"<?php if (isset($erros['aprendizados'])) echo ' hidden'; ?>>Um aprendizado por linha.</p>
                    <p class="campo__erro" id="area-aprendizados-erro" aria-live="polite"<?php if (!isset($erros['aprendizados'])) echo ' hidden'; ?>><?php echo e($erros['aprendizados'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="area-topicos">Tópicos</label>
                    <input class="campo__controle" type="text" id="area-topicos" name="topicos"
                           value="<?php echo e($valores['topicos'] ?? ''); ?>" maxlength="160"
                           placeholder="Ex.: HTML, CSS, JavaScript"
                           <?php echo estado_campo($erros, 'topicos', 'area-topicos'); ?>>
                    <p class="campo__ajuda" id="area-topicos-ajuda"<?php if (isset($erros['topicos'])) echo ' hidden'; ?>>Tópicos separados por vírgula (até 160 caracteres).</p>
                    <p class="campo__erro" id="area-topicos-erro" aria-live="polite"<?php if (!isset($erros['topicos'])) echo ' hidden'; ?>><?php echo e($erros['topicos'] ?? ''); ?></p>
                </div>

                <div class="formulario__acoes">
                    <button class="btn btn-primary" type="submit"><?php echo $editando ? 'Salvar alterações' : 'Criar área'; ?></button>
                    <a class="btn btn-ghost" href="index.php?pagina=gerenciar-areas">Cancelar</a>
                </div>
            </form>
        </div>
    </section>
</main>

