<?php
// Protótipo: os valores preenchidos são fictícios e não são gravados.
?>
<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="formulario-pagina container" aria-labelledby="titulo-cadastro">
        <div class="formulario-cabecalho">
            <a class="link-voltar" href="index.php?pagina=home"><span aria-hidden="true">&larr;</span> Voltar para a página inicial</a>
            <h1 id="titulo-cadastro">Criar conta</h1>
            <p>Preencha seus dados para explorar áreas, iniciar trilhas e acompanhar seu progresso.</p>
        </div>

        <div class="cartao-formulario">
            <div class="alerta alerta--sucesso" role="status" aria-live="polite" tabindex="-1" data-alerta-prototipo hidden>
                <span class="alerta__icone" aria-hidden="true">&#10003;</span>
                <p><span data-alerta-texto></span></p>
            </div>

            <!-- Protótipo: o envio é bloqueado no cliente; nenhum dado é processado. -->
            <form class="formulario" action="#" method="post" data-formulario-prototipo
                  data-mensagem-prototipo="Protótipo: conta criada com dados fictícios. Nenhum dado foi salvo.">
                <div class="campo">
                    <label class="campo__label" for="cadastro-nome">Nome</label>
                    <input class="campo__controle" type="text" id="cadastro-nome" name="nome"
                           value="Ana Oliveira" autocomplete="name" required minlength="3" maxlength="80"
                           aria-describedby="cadastro-nome-ajuda">
                    <p class="campo__ajuda" id="cadastro-nome-ajuda">Como você quer ser chamado(a) no TechPath.</p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="cadastro-email">E-mail</label>
                    <input class="campo__controle" type="email" id="cadastro-email" name="email"
                           value="ana.oliveira@example.com" autocomplete="email" required maxlength="120"
                           spellcheck="false" aria-describedby="cadastro-email-ajuda">
                    <p class="campo__ajuda" id="cadastro-email-ajuda">Você usará este e-mail para entrar na sua conta.</p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="cadastro-senha">Senha</label>
                    <div class="campo__grupo">
                        <input class="campo__controle" type="password" id="cadastro-senha" name="senha"
                               autocomplete="new-password" required minlength="8" maxlength="72"
                               placeholder="Crie uma senha" aria-describedby="cadastro-senha-ajuda">
                        <button class="campo__botao" type="button" data-senha-visivel
                                aria-controls="cadastro-senha" aria-pressed="false" aria-label="Mostrar senha">Mostrar</button>
                    </div>
                    <p class="campo__ajuda" id="cadastro-senha-ajuda">Use pelo menos 8 caracteres, com letras e números.</p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="cadastro-confirmacao">Confirmar senha</label>
                    <div class="campo__grupo">
                        <input class="campo__controle" type="password" id="cadastro-confirmacao" name="senha_confirmacao"
                               autocomplete="new-password" required minlength="8" maxlength="72"
                               placeholder="Repita a senha" aria-describedby="cadastro-confirmacao-ajuda">
                        <button class="campo__botao" type="button" data-senha-visivel
                                aria-controls="cadastro-confirmacao" aria-pressed="false" aria-label="Mostrar confirmação de senha">Mostrar</button>
                    </div>
                    <p class="campo__ajuda" id="cadastro-confirmacao-ajuda">Digite a mesma senha para confirmar.</p>
                </div>

                <button class="btn btn-primary formulario__enviar" type="submit">Criar conta</button>
            </form>

            <p class="formulario__rodape">Já tem conta? <a href="index.php?pagina=login">Entrar</a></p>
        </div>

        <aside class="dica-prototipo" aria-labelledby="dica-cadastro">
            <h2 id="dica-cadastro">Dados de exemplo</h2>
            <p>
                Nome e e-mail estão preenchidos com dados fictícios (<code>Ana Oliveira</code>,
                <code>ana.oliveira@example.com</code>). Deixamos as senhas vazias para você testar o preenchimento
                usando apenas o teclado.
            </p>
        </aside>
    </section>
</main>
