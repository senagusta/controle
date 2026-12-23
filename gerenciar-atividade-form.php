<?php
require __DIR__ . '/partials/guard.php';
require __DIR__ . '/partials/campo-estado.php';

$erros = $crud_erros ?? [];
$valores = $crud_valores ?? [
    'id' => '0',
    'trilha_id' => '0',
    'posicao' => '1',
    'titulo' => '',
    'descricao' => '',
];
$editando = (int) ($valores['id'] ?? 0) > 0;
$opcoes_pai = $crud_opcoes_pai ?? [];
$posicoes_por_trilha = $crud_posicoes_por_trilha ?? [];
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="formulario-pagina container" aria-labelledby="titulo-form-atividade">
        <div class="formulario-cabecalho">
            <a class="link-voltar" href="index.php?pagina=gerenciar-atividades"><span aria-hidden="true">&larr;</span> Voltar para atividades</a>
            <h1 id="titulo-form-atividade"><?php echo $editando ? 'Editar atividade' : 'Nova Atividade'; ?></h1>
            <p><?php echo $editando ? 'Atualize as informações da atividade.' : 'Preencha as informações da nova atividade da trilha.'; ?></p>
        </div>

        <div class="cartao-formulario">
            <?php if (!empty($erros['geral'])): ?>
                <div class="alerta alerta--erro" role="alert" tabindex="-1">
                    <span class="alerta__icone" aria-hidden="true">!</span>
                    <p><?php echo e($erros['geral']); ?></p>
                </div>
            <?php endif; ?>

            <form class="formulario"
                  action="index.php?pagina=gerenciar-atividade-form<?php if ($editando) echo '&amp;id=' . (int) $valores['id']; ?>"
                  method="post"
                  data-formulario-crud-atividade
                  data-editando="<?php echo $editando ? 'true' : 'false'; ?>"
                  data-posicoes-por-trilha="<?php echo e((string) json_encode($posicoes_por_trilha)); ?>">
                <?php echo csrf_campo(); ?>
                <input type="hidden" name="acao" value="salvar_atividade">
                <input type="hidden" name="id" value="<?php echo (int) $valores['id']; ?>">

                <div class="campo">
                    <label class="campo__label" for="atividade-trilha">Trilha pai</label>
                    <select class="campo__controle" id="atividade-trilha" name="trilha_id" required
                            <?php echo estado_campo($erros, 'trilha_id', 'atividade-trilha'); ?>>
                        <option value="0">Selecione uma trilha</option>
                        <?php foreach ($opcoes_pai as $id_pai => $nome_pai): ?>
                            <option value="<?php echo (int) $id_pai; ?>"<?php if ((int) ($valores['trilha_id'] ?? 0) === (int) $id_pai) echo ' selected'; ?>><?php echo e($nome_pai); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="campo__ajuda" id="atividade-trilha-ajuda"<?php if (isset($erros['trilha_id'])) echo ' hidden'; ?>>Trilha à qual esta atividade pertence.</p>
                    <p class="campo__erro" id="atividade-trilha-erro" aria-live="polite"<?php if (!isset($erros['trilha_id'])) echo ' hidden'; ?>><?php echo e($erros['trilha_id'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="atividade-posicao">Posição</label>
                    <input class="campo__controle" type="number" id="atividade-posicao" name="posicao"
                           value="<?php echo e($valores['posicao'] ?? ''); ?>"
                           required min="1" step="1"
                           <?php echo estado_campo($erros, 'posicao', 'atividade-posicao'); ?>>
                    <p class="campo__ajuda" id="atividade-posicao-ajuda"<?php if (isset($erros['posicao'])) echo ' hidden'; ?>>Ordem na trilha: cada posição só pode ser usada uma vez por trilha.</p>
                    <p class="campo__erro" id="atividade-posicao-erro" aria-live="polite"<?php if (!isset($erros['posicao'])) echo ' hidden'; ?>><?php echo e($erros['posicao'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="atividade-titulo">Título</label>
                    <input class="campo__controle" type="text" id="atividade-titulo" name="titulo"
                           value="<?php echo e($valores['titulo'] ?? ''); ?>"
                           required minlength="3" maxlength="160"
                           <?php echo estado_campo($erros, 'titulo', 'atividade-titulo'); ?>>
                    <p class="campo__ajuda" id="atividade-titulo-ajuda"<?php if (isset($erros['titulo'])) echo ' hidden'; ?>>Título da atividade (3 a 160 caracteres).</p>
                    <p class="campo__erro" id="atividade-titulo-erro" aria-live="polite"<?php if (!isset($erros['titulo'])) echo ' hidden'; ?>><?php echo e($erros['titulo'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="atividade-descricao">Descrição</label>
                    <textarea class="campo__controle campo__controle--area" id="atividade-descricao" name="descricao"
                              rows="5" required minlength="10" maxlength="5000"
                              <?php echo estado_campo($erros, 'descricao', 'atividade-descricao'); ?>><?php echo e($valores['descricao'] ?? ''); ?></textarea>
                    <p class="campo__ajuda" id="atividade-descricao-ajuda"<?php if (isset($erros['descricao'])) echo ' hidden'; ?>>Explique o que a pessoa deve fazer (10 a 5000 caracteres).</p>
                    <p class="campo__erro" id="atividade-descricao-erro" aria-live="polite"<?php if (!isset($erros['descricao'])) echo ' hidden'; ?>><?php echo e($erros['descricao'] ?? ''); ?></p>
                </div>

                <div class="formulario__acoes">
                    <button class="btn btn-primary" type="submit"><?php echo $editando ? 'Salvar alterações' : 'Criar atividade'; ?></button>
                    <a class="btn btn-ghost" href="index.php?pagina=gerenciar-atividades">Cancelar</a>
                </div>
            </form>
        </div>
    </section>
</main>

