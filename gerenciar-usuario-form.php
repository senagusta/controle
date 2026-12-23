<?php
require __DIR__ . '/partials/guard.php';

$erros = $crud_erros ?? [];
$valores = $crud_valores ?? ['id' => '0', 'nome' => '', 'email' => ''];
$editando = (int) ($valores['id'] ?? 0) > 0;
$tem_erro_nome = isset($erros['nome']);
$tem_erro_email = isset($erros['email']);
$tem_erro_senha = isset($erros['senha']);
$tem_erro_confirmacao = isset($erros['senha_confirmacao']);
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="formulario-pagina container" aria-labelledby="titulo-form-usuario">
        <div class="formulario-cabecalho">
            <a class="link-voltar" href="index.php?pagina=gerenciar-usuarios"><span aria-hidden="true">&larr;</span> Voltar para usuários</a>
            <h1 id="titulo-form-usuario"><?php echo $editando ? 'Editar usuário' : 'Novo Usuário'; ?></h1>
            <p><?php echo $editando ? 'Atualize os dados da conta.' : 'Preencha os dados para criar uma nova conta.'; ?></p>
        </div>

        <div class="cartao-formulario">
            <?php if (!empty($erros['geral'])): ?>
                <div class="alerta alerta--erro" role="alert" tabindex="-1">
                    <span class="alerta__icone" aria-hidden="true">!</span>
                    <p><?php echo e($erros['geral']); ?></p>
                </div>
            <?php endif; ?>

            <form class="formulario"
                  action="index.php?pagina=gerenciar-usuario-form<?php if ($editando) echo '&amp;id=' . (int) $valores['id']; ?>"
                  method="post" data-formulario-crud-usuario>
                <?php echo csrf_campo(); ?>
                <input type="hidden" name="acao" value="salvar_usuario">
                <input type="hidden" name="id" value="<?php echo (int) $valores['id']; ?>">

                <div class="campo">
                    <label class="campo__label" for="usuario-nome">Nome</label>
                    <input class="campo__controle" type="text" id="usuario-nome" name="nome"
                           value="<?php echo e($valores['nome'] ?? ''); ?>" autocomplete="name"
                           required minlength="3" maxlength="80"
                           <?php if ($tem_erro_nome) echo 'aria-invalid="true"'; ?>
                           aria-describedby="usuario-nome-ajuda<?php if ($tem_erro_nome) echo ' usuario-nome-erro'; ?>">
                    <p class="campo__ajuda" id="usuario-nome-ajuda">Entre 3 e 80 caracteres.</p>
                    <p class="campo__erro" id="usuario-nome-erro" aria-live="polite"<?php if (!$tem_erro_nome) echo ' hidden'; ?>><?php echo e($erros['nome'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="usuario-email">E-mail</label>
                    <input class="campo__controle" type="email" id="usuario-email" name="email"
                           value="<?php echo e($valores['email'] ?? ''); ?>" autocomplete="email"
                           required maxlength="120" spellcheck="false"
                           <?php if ($tem_erro_email) echo 'aria-invalid="true"'; ?>
                           aria-describedby="usuario-email-ajuda<?php if ($tem_erro_email) echo ' usuario-email-erro'; ?>">
                    <p class="campo__ajuda" id="usuario-email-ajuda">Cada usuário precisa de um e-mail único.</p>
                    <p class="campo__erro" id="usuario-email-erro" aria-live="polite"<?php if (!$tem_erro_email) echo ' hidden'; ?>><?php echo e($erros['email'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="usuario-senha">Senha</label>
                    <div class="campo__grupo">
                        <input class="campo__controle" type="password" id="usuario-senha" name="senha"
                               autocomplete="new-password" minlength="8" maxlength="72"
                               placeholder="<?php echo $editando ? 'Deixe em branco para manter a atual' : 'Crie uma senha'; ?>"
                               <?php if (!$editando) echo 'required'; ?>
                               <?php if ($tem_erro_senha) echo 'aria-invalid="true"'; ?>
                               aria-describedby="usuario-senha-ajuda<?php if ($tem_erro_senha) echo ' usuario-senha-erro'; ?>">
                        <button class="campo__botao" type="button" data-senha-visivel
                                aria-controls="usuario-senha" aria-pressed="false" aria-label="Mostrar senha">Mostrar</button>
                    </div>
                    <p class="campo__ajuda" id="usuario-senha-ajuda">
                        <?php echo $editando ? 'Preencha apenas para trocar a senha (mínimo 8 caracteres).' : 'Use pelo menos 8 caracteres, com letras e números.'; ?>
                    </p>
                    <p class="campo__erro" id="usuario-senha-erro" aria-live="polite"<?php if (!$tem_erro_senha) echo ' hidden'; ?>><?php echo e($erros['senha'] ?? ''); ?></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="usuario-confirmacao">Confirmar senha</label>
                    <div class="campo__grupo">
                        <input class="campo__controle" type="password" id="usuario-confirmacao" name="senha_confirmacao"
                               autocomplete="new-password" minlength="8" maxlength="72"
                               placeholder="<?php echo $editando ? 'Repita a nova senha, se houver' : 'Repita a senha'; ?>"
                               <?php if ($tem_erro_confirmacao) echo 'aria-invalid="true"'; ?>
                               aria-describedby="usuario-confirmacao-ajuda<?php if ($tem_erro_confirmacao) echo ' usuario-confirmacao-erro'; ?>">
                        <button class="campo__botao" type="button" data-senha-visivel
                                aria-controls="usuario-confirmacao" aria-pressed="false" aria-label="Mostrar confirmação de senha">Mostrar</button>
                    </div>
                    <p class="campo__ajuda" id="usuario-confirmacao-ajuda">Digite a mesma senha para confirmar.</p>
                    <p class="campo__erro" id="usuario-confirmacao-erro" aria-live="polite"<?php if (!$tem_erro_confirmacao) echo ' hidden'; ?>><?php echo e($erros['senha_confirmacao'] ?? ''); ?></p>
                </div>

                <div class="formulario__acoes">
                    <button class="btn btn-primary" type="submit"><?php echo $editando ? 'Salvar alterações' : 'Criar usuário'; ?></button>
                    <a class="btn btn-ghost" href="index.php?pagina=gerenciar-usuarios">Cancelar</a>
                </div>
            </form>
        </div>
    </section>
</main>

