<?php
require __DIR__ . '/partials/guard.php';
require __DIR__ . '/partials/campo-estado.php';

$erros = $crud_erros ?? [];
$valores = $crud_valores ?? [
    'id' => '0',
    'area_id' => '0',
    'nome' => '',
    'descricao' => '',
    'nivel' => 'iniciante',
    'duracao' => '',
    'icone' => '',
    'tags' => '',
];
$editando = (int) ($valores['id'] ?? 0) > 0;
$opcoes_pai = $crud_opcoes_pai ?? [];
$niveis = $crud_niveis ?? [];
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="formulario-pagina container" aria-labelledby="titulo-form-trilha">
        <div class="formulario-cabecalho">
            <a class="link-voltar" href="index.php?pagina=gerenciar-trilhas"><span aria-hidden="true">&larr;</span> Voltar para trilhas</a>
            <h1 id="titulo-form-trilha"><?php echo $editando ? 'Editar trilha' : 'Nova Trilha'; ?></h1>
            <p><?php echo $editando ? 'Atualize as informações da trilha.' : 'Preencha as informações da nova trilha de aprendizagem.'; ?></p>
        </div>

        <div class="cartao-formulario">
            <?php if (!empty($erros['geral'])): ?>
                <div class="alerta alerta--erro" role="alert" tabindex="-1">
                    <span class="alerta__icone" aria-hidden="true">!</span>
                    <p><?php echo e($erros['geral']); ?></p>
                </div>
            <?php endif; ?>

            <form class="formulario"
                  action="index.php?pagina=gerenciar-trilha-form<?php if ($editando) echo '&amp;id=' . (int) $valores['id']; ?>"
                  method="post">
                <?php echo csrf_campo(); ?>
                <input type="hidden" name="acao" value="salvar_trilha">
                <input type="hidden" name="id" value="<?php echo (int) $valores['id']; ?>">

                <div class="campo">
                    <label class="campo__label" for="trilha-area">Área pai</label>
                    <select class="campo__controle" id="trilha-area" name="area_id" required
                            <?php echo estado_campo($erros, 'area_id', 'trilha-area'); ?>>
                        <option value="0">Selecione uma área</option>
                        <?php foreach ($opcoes_pai as $id_pai => $nome_pai): ?>
                            <option value="<?php echo (int) $id_pai; ?>"<?php if ((int) ($valores['area_id'] ?? 0) === (int) $id_pai) echo ' selected'; ?>><?php echo e($nome_pai); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="campo__ajuda" id="trilha-area-ajuda"<?php if (isset($erros['area_id'])) echo ' hidden'; ?>>Área de tecnologia à qual esta trilha pertence.</p>
                    <p class="campo__erro" id="trilha-area-erro" aria-live="polite"<?php if (!isset($erros['area_id'])) echo ' hidden'; ?>><?php echo e($erros['area_id'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="trilha-nome">Nome</label>
                    <input class="campo__controle" type="text" id="trilha-nome" name="nome"
                           value="<?php echo e($valores['nome'] ?? ''); ?>"
                           required minlength="3" maxlength="120"
                           <?php echo estado_campo($erros, 'nome', 'trilha-nome'); ?>>
                    <p class="campo__ajuda" id="trilha-nome-ajuda"<?php if (isset($erros['nome'])) echo ' hidden'; ?>>Nome da trilha exibido no catálogo (3 a 120 caracteres).</p>
                    <p class="campo__erro" id="trilha-nome-erro" aria-live="polite"<?php if (!isset($erros['nome'])) echo ' hidden'; ?>><?php echo e($erros['nome'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="trilha-descricao">Descrição</label>
                    <textarea class="campo__controle campo__controle--area" id="trilha-descricao" name="descricao"
                              rows="5" required minlength="10" maxlength="5000"
                              <?php echo estado_campo($erros, 'descricao', 'trilha-descricao'); ?>><?php echo e($valores['descricao'] ?? ''); ?></textarea>
                    <p class="campo__ajuda" id="trilha-descricao-ajuda"<?php if (isset($erros['descricao'])) echo ' hidden'; ?>>Apresente o que a pessoa vai aprender (10 a 5000 caracteres).</p>
                    <p class="campo__erro" id="trilha-descricao-erro" aria-live="polite"<?php if (!isset($erros['descricao'])) echo ' hidden'; ?>><?php echo e($erros['descricao'] ?? ''); ?></p>
                </div>

                <div class="formulario__linha">
                    <div class="campo">
                        <label class="campo__label" for="trilha-nivel">Nível</label>
                        <select class="campo__controle" id="trilha-nivel" name="nivel" required
                                <?php echo estado_campo($erros, 'nivel', 'trilha-nivel'); ?>>
                            <?php foreach ($niveis as $chave => $rotulo): ?>
                                <option value="<?php echo e($chave); ?>"<?php if (($valores['nivel'] ?? '') === $chave) echo ' selected'; ?>><?php echo e($rotulo); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="campo__ajuda" id="trilha-nivel-ajuda"<?php if (isset($erros['nivel'])) echo ' hidden'; ?>>Dificuldade esperada para esta trilha.</p>
                        <p class="campo__erro" id="trilha-nivel-erro" aria-live="polite"<?php if (!isset($erros['nivel'])) echo ' hidden'; ?>><?php echo e($erros['nivel'] ?? ''); ?></p>
                    </div>

                    <div class="campo">
                        <label class="campo__label" for="trilha-duracao">Duração</label>
                        <input class="campo__controle" type="text" id="trilha-duracao" name="duracao"
                               value="<?php echo e($valores['duracao'] ?? ''); ?>" maxlength="40"
                               placeholder="Ex.: 4 semanas"
                               <?php echo estado_campo($erros, 'duracao', 'trilha-duracao'); ?>>
                        <p class="campo__ajuda" id="trilha-duracao-ajuda"<?php if (isset($erros['duracao'])) echo ' hidden'; ?>>Estimativa de tempo (até 40 caracteres).</p>
                        <p class="campo__erro" id="trilha-duracao-erro" aria-live="polite"<?php if (!isset($erros['duracao'])) echo ' hidden'; ?>><?php echo e($erros['duracao'] ?? ''); ?></p>
                    </div>
                </div>

                <div class="formulario__linha">
                    <div class="campo">
                        <label class="campo__label" for="trilha-icone">Ícone</label>
                        <input class="campo__controle" type="text" id="trilha-icone" name="icone"
                               value="<?php echo e($valores['icone'] ?? ''); ?>" maxlength="20"
                               placeholder="Ex.: &lt;/&gt;"
                               <?php echo estado_campo($erros, 'icone', 'trilha-icone'); ?>>
                        <p class="campo__ajuda" id="trilha-icone-ajuda"<?php if (isset($erros['icone'])) echo ' hidden'; ?>>Símbolo ou emoji curto (até 20 caracteres).</p>
                        <p class="campo__erro" id="trilha-icone-erro" aria-live="polite"<?php if (!isset($erros['icone'])) echo ' hidden'; ?>><?php echo e($erros['icone'] ?? ''); ?></p>
                    </div>

                    <div class="campo">
                        <label class="campo__label" for="trilha-tags">Tags</label>
                        <input class="campo__controle" type="text" id="trilha-tags" name="tags"
                               value="<?php echo e($valores['tags'] ?? ''); ?>" maxlength="160"
                               placeholder="Ex.: lógica, projetos"
                               <?php echo estado_campo($erros, 'tags', 'trilha-tags'); ?>>
                        <p class="campo__ajuda" id="trilha-tags-ajuda"<?php if (isset($erros['tags'])) echo ' hidden'; ?>>Palavras-chave separadas por vírgula (até 160 caracteres).</p>
                        <p class="campo__erro" id="trilha-tags-erro" aria-live="polite"<?php if (!isset($erros['tags'])) echo ' hidden'; ?>><?php echo e($erros['tags'] ?? ''); ?></p>
                    </div>
                </div>

                <div class="formulario__acoes">
                    <button class="btn btn-primary" type="submit"><?php echo $editando ? 'Salvar alterações' : 'Criar trilha'; ?></button>
                    <a class="btn btn-ghost" href="index.php?pagina=gerenciar-trilhas">Cancelar</a>
                </div>
            </form>
        </div>
    </section>
</main>

