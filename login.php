<main id="conteudo" class="conteudo" tabindex="-1">
    <section class="formulario-pagina container" aria-labelledby="titulo-login">
        <div class="formulario-cabecalho">
            <a class="link-voltar" href="index.php?pagina=home"><span aria-hidden="true">&larr;</span> Voltar para a página inicial</a>
            <h1 id="titulo-login">Entrar</h1>
            <p>Entre com sua conta para acessar trilhas e acompanhar seu progresso.</p>
        </div>

        <div class="cartao-formulario">
            <div class="alerta alerta--info" role="status">
                <span class="alerta__icone" aria-hidden="true">&#8505;</span>
                <p>Use a conta de demonstração abaixo. Nenhum dado será enviado neste protótipo.</p>
            </div>

            <div class="alerta alerta--sucesso" role="status" aria-live="polite" tabindex="-1" data-alerta-prototipo hidden>
                <span class="alerta__icone" aria-hidden="true">&#10003;</span>
                <p><span data-alerta-texto></span></p>
            </div>

            <!-- Protótipo: o envio é bloqueado no cliente; nenhum dado é processado. -->
            <form class="formulario" action="#" method="post" data-formulario-prototipo data-formulario-login novalidate
                  data-mensagem-prototipo="Protótipo: login realizado com dados fictícios. Nenhum dado foi enviado.">
                <div class="campo">
                    <label class="campo__label" for="login-email">E-mail</label>
                    <input class="campo__controle" type="email" id="login-email" name="email"
                           value="ana.oliveira@example.com" autocomplete="email" required maxlength="120"
                           spellcheck="false" aria-describedby="login-email-ajuda">
                    <p class="campo__ajuda" id="login-email-ajuda">Informe o e-mail usado no cadastro.</p>
                    <p class="campo__erro" id="login-email-erro" aria-live="polite" hidden></p>
                </div>

                <div class="campo">
                    <label class="campo__label" for="login-senha">Senha</label>
                    <div class="campo__grupo">
                        <input class="campo__controle" type="password" id="login-senha" name="senha"
                               autocomplete="current-password" required minlength="8" maxlength="72"
                               placeholder="Digite sua senha" aria-describedby="login-senha-ajuda">
                        <button class="campo__botao" type="button" data-senha-visivel
                                aria-controls="login-senha" aria-pressed="false" aria-label="Mostrar senha">Mostrar</button>
                    </div>
                    <p class="campo__ajuda" id="login-senha-ajuda">Neste protótipo, use qualquer senha com 8 caracteres.</p>
                    <p class="campo__erro" id="login-senha-erro" aria-live="polite" hidden></p>
                </div>

                <button class="btn btn-primary formulario__enviar" type="submit">Entrar</button>
            </form>

            <p class="formulario__rodape">Não tem conta? <a href="index.php?pagina=cadastro">Criar conta</a></p>
        </div>

        <aside class="dica-prototipo" aria-labelledby="dica-login">
            <h2 id="dica-login">Conta de demonstração</h2>
            <p>
                E-mail: <code>ana.oliveira@example.com</code>. Para testar a navegação pelo teclado, digite qualquer
                senha fictícia com pelo menos 8 caracteres. Nada é enviado ou gravado.
            </p>
        </aside>
    </section>
</main>
