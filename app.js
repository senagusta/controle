document.addEventListener('DOMContentLoaded', function () {
    const botaoMenu = document.getElementById('menu-botao');
    const menu = document.getElementById('menu-principal');

    if (botaoMenu && menu) {
        function fecharMenu(devolverFoco) {
            menu.classList.remove('is-aberto');
            botaoMenu.setAttribute('aria-expanded', 'false');

            if (devolverFoco) {
                botaoMenu.focus();
            }
        }

        botaoMenu.addEventListener('click', function () {
            const aberto = menu.classList.toggle('is-aberto');
            botaoMenu.setAttribute('aria-expanded', aberto ? 'true' : 'false');
        });

        document.addEventListener('keydown', function (evento) {
            if (evento.key === 'Escape' && menu.classList.contains('is-aberto')) {
                fecharMenu(true);
            }
        });

        document.addEventListener('click', function (evento) {
            if (!menu.contains(evento.target) && !botaoMenu.contains(evento.target)) {
                fecharMenu(false);
            }
        });

        const desktop = window.matchMedia('(min-width: 768px)');
        desktop.addEventListener('change', function (evento) {
            if (evento.matches) {
                fecharMenu(false);
            }
        });
    }

    document.querySelectorAll('[data-senha-visivel]').forEach(function (botao) {
        botao.addEventListener('click', function () {
            const campo = document.getElementById(botao.getAttribute('aria-controls'));
            if (!campo) {
                return;
            }

            const mostrar = campo.type === 'password';
            campo.type = mostrar ? 'text' : 'password';
            botao.textContent = mostrar ? 'Ocultar' : 'Mostrar';
            botao.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
            botao.setAttribute('aria-pressed', mostrar ? 'true' : 'false');
        });
    });

    // Validação do login: mostra erros ao sair do campo e ao tentar enviar.
    const formularioLogin = document.querySelector('[data-formulario-login]');

    if (formularioLogin) {
        const alertaLogin = document.querySelector('[data-alerta-prototipo]');
        const camposLogin = [
            {
                input: document.getElementById('login-email'),
                erro: document.getElementById('login-email-erro'),
                validar: function (valor) {
                    const email = valor.trim();

                    if (email === '') {
                        return 'Informe seu e-mail.';
                    }

                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
                        return 'Digite um e-mail válido, como nome@exemplo.com.';
                    }

                    return '';
                }
            },
            {
                input: document.getElementById('login-senha'),
                erro: document.getElementById('login-senha-erro'),
                validar: function (valor) {
                    if (valor === '') {
                        return 'Informe sua senha.';
                    }

                    if (valor.length < 8) {
                        return 'A senha precisa ter pelo menos 8 caracteres.';
                    }

                    return '';
                }
            }
        ].filter(function (campo) {
            return campo.input && campo.erro;
        });

        function exibirErroLogin(campo, mensagem) {
            const input = campo.input;
            const erro = campo.erro;

            if (!input.dataset.describedbyBase) {
                input.dataset.describedbyBase = input.getAttribute('aria-describedby') || '';
            }

            if (mensagem !== '') {
                erro.textContent = mensagem;
                erro.hidden = false;
                input.setAttribute('aria-invalid', 'true');
                input.setAttribute('aria-describedby', (input.dataset.describedbyBase + ' ' + erro.id).trim());
            } else {
                erro.textContent = '';
                erro.hidden = true;
                input.removeAttribute('aria-invalid');
                input.setAttribute('aria-describedby', input.dataset.describedbyBase);
            }
        }

        function validarCampoLogin(campo) {
            const mensagem = campo.validar(campo.input.value);
            exibirErroLogin(campo, mensagem);

            return mensagem === '';
        }

        function validarFormularioLogin() {
            let primeiroInvalido = null;

            camposLogin.forEach(function (campo) {
                if (!validarCampoLogin(campo) && primeiroInvalido === null) {
                    primeiroInvalido = campo.input;
                }
            });

            return primeiroInvalido;
        }

        function esconderAlertaLogin() {
            if (alertaLogin) {
                alertaLogin.hidden = true;
            }
        }

        camposLogin.forEach(function (campo) {
            campo.input.addEventListener('blur', function () {
                validarCampoLogin(campo);
            });

            campo.input.addEventListener('input', function () {
                esconderAlertaLogin();

                // Depois do primeiro erro, atualiza a mensagem enquanto a pessoa digita.
                if (campo.input.getAttribute('aria-invalid') === 'true') {
                    validarCampoLogin(campo);
                }
            });
        });

        formularioLogin.addEventListener('submit', function (evento) {
            const primeiroInvalido = validarFormularioLogin();

            if (primeiroInvalido) {
                evento.preventDefault();
                evento.stopImmediatePropagation();
                esconderAlertaLogin();
                primeiroInvalido.focus();
            }
        });
    }

    // Protótipo visual: impede o envio real e confirma a ação na própria página.
    document.querySelectorAll('[data-formulario-prototipo]').forEach(function (formulario) {
        formulario.addEventListener('submit', function (evento) {
            evento.preventDefault();

            const botao = formulario.querySelector('[type="submit"]');
            const alerta = document.querySelector('[data-alerta-prototipo]');
            const textoAlerta = alerta ? alerta.querySelector('[data-alerta-texto]') : null;
            const mensagem = formulario.getAttribute('data-mensagem-prototipo') || 'Protótipo: nenhum dado foi enviado.';

            if (botao) {
                const rotuloOriginal = botao.textContent;
                botao.disabled = true;
                botao.textContent = 'Aguarde...';

                window.setTimeout(function () {
                    botao.disabled = false;
                    botao.textContent = rotuloOriginal;

                    if (alerta && textoAlerta) {
                        textoAlerta.textContent = mensagem;
                        alerta.hidden = false;
                        alerta.focus();
                    }
                }, 400);
            }
        });
    });

    // Protótipo visual: simula a conclusão de uma atividade sem gravar no servidor.
    const paginaAtividades = document.querySelector('[data-pagina-atividades]');

    if (paginaAtividades) {
        const listaPendentes = paginaAtividades.querySelector('[data-lista-pendentes]');
        const listaConcluidas = paginaAtividades.querySelector('[data-lista-concluidas]');
        const alerta = paginaAtividades.querySelector('[data-alerta-atividade]');
        const alertaTexto = paginaAtividades.querySelector('[data-alerta-atividade-texto]');
        const pendentesVazio = paginaAtividades.querySelector('[data-pendentes-vazio]');
        const barra = paginaAtividades.querySelector('[data-barra-progresso]');
        const preenchimento = paginaAtividades.querySelector('[data-barra-preenchimento]');
        const textoProgresso = paginaAtividades.querySelector('[data-progresso-texto]');
        const contagemPendentes = paginaAtividades.querySelector('[data-contagem-pendentes]');
        const contagemConcluidas = paginaAtividades.querySelector('[data-contagem-concluidas]');

        function atualizarProgresso() {
            const total = parseInt(paginaAtividades.getAttribute('data-total'), 10) || 0;
            const concluidas = parseInt(paginaAtividades.getAttribute('data-concluidas'), 10) || 0;
            const pendentes = Math.max(total - concluidas, 0);
            const percentual = total > 0 ? Math.round((concluidas / total) * 100) : 0;

            if (textoProgresso) {
                textoProgresso.textContent = concluidas + ' de ' + total + ' concluídas (' + percentual + '%)';
            }

            if (preenchimento) {
                preenchimento.style.width = percentual + '%';
            }

            if (barra) {
                barra.setAttribute('aria-valuenow', String(percentual));
                barra.setAttribute('aria-valuetext', concluidas + ' de ' + total + ' atividades concluídas');
            }

            if (contagemPendentes) {
                contagemPendentes.textContent = String(pendentes);
                contagemPendentes.setAttribute('aria-label', pendentes + (pendentes === 1 ? ' atividade pendente' : ' atividades pendentes'));
            }

            if (contagemConcluidas) {
                contagemConcluidas.textContent = String(concluidas);
                contagemConcluidas.setAttribute('aria-label', concluidas + (concluidas === 1 ? ' atividade concluída' : ' atividades concluídas'));
            }

            if (pendentesVazio) {
                pendentesVazio.hidden = pendentes !== 0;
            }

            if (listaPendentes) {
                listaPendentes.hidden = pendentes === 0;
            }
        }

        paginaAtividades.querySelectorAll('[data-formulario-atividade]').forEach(function (formulario) {
            formulario.addEventListener('submit', function (evento) {
                evento.preventDefault();

                const item = formulario.closest('[data-atividade]');
                const botao = formulario.querySelector('[type="submit"]');

                if (!item || !botao || !listaConcluidas) {
                    return;
                }

                const posicao = item.getAttribute('data-atividade-posicao') || '';
                const titulo = item.getAttribute('data-atividade-titulo') || '';

                botao.disabled = true;
                botao.textContent = 'Salvando...';

                window.setTimeout(function () {
                    const concluida = document.createElement('li');
                    concluida.className = 'atividade-concluida';
                    concluida.setAttribute('data-posicao', posicao);

                    const check = document.createElement('span');
                    check.className = 'atividade-concluida__check';
                    check.setAttribute('aria-hidden', 'true');
                    check.textContent = '\u2713';

                    const texto = document.createElement('span');
                    const oculto = document.createElement('span');
                    oculto.className = 'visualmente-oculto';
                    oculto.textContent = 'Concluída: ';
                    texto.appendChild(oculto);
                    texto.appendChild(document.createTextNode(posicao + '. ' + titulo));

                    concluida.appendChild(check);
                    concluida.appendChild(texto);

                    const proximaConcluida = Array.from(listaConcluidas.querySelectorAll('[data-posicao]')).find(function (outra) {
                        return (parseInt(outra.getAttribute('data-posicao'), 10) || 0) > (parseInt(posicao, 10) || 0);
                    });

                    if (proximaConcluida) {
                        listaConcluidas.insertBefore(concluida, proximaConcluida);
                    } else {
                        listaConcluidas.appendChild(concluida);
                    }

                    item.remove();

                    const concluidas = (parseInt(paginaAtividades.getAttribute('data-concluidas'), 10) || 0) + 1;
                    paginaAtividades.setAttribute('data-concluidas', String(concluidas));
                    atualizarProgresso();

                    if (alerta && alertaTexto) {
                        alertaTexto.textContent = 'Ótimo! Atividade concluída.';
                        alerta.hidden = false;
                        alerta.focus();
                    }
                }, 500);
            });
        });
    }

    // Home: rola até as áreas em destaque sem sair da página.
    const linkExplorarAreas = document.querySelector('[data-rolar-para]');

    if (linkExplorarAreas) {
        linkExplorarAreas.addEventListener('click', function (evento) {
            if (evento.button !== 0 || evento.ctrlKey || evento.metaKey || evento.shiftKey || evento.altKey) {
                return;
            }

            const alvo = document.getElementById(linkExplorarAreas.getAttribute('data-rolar-para'));

            if (!alvo) {
                return;
            }

            evento.preventDefault();

            const reduzirMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const titulo = alvo.querySelector('h2');

            if (titulo) {
                titulo.focus({preventScroll: true});
            }

            alvo.scrollIntoView({
                behavior: reduzirMovimento ? 'auto' : 'smooth',
                block: 'start'
            });
        });
    }

    // Home: anima os números quando a seção aparece na tela.
    const contadores = document.querySelectorAll('[data-contador]');

    if (contadores.length > 0 && 'IntersectionObserver' in window) {
        const reduzirMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!reduzirMovimento) {
            const observadorContadores = new IntersectionObserver(function (entradas) {
                entradas.forEach(function (entrada) {
                    if (!entrada.isIntersecting) {
                        return;
                    }

                    const elemento = entrada.target;
                    const alvo = parseInt(elemento.getAttribute('data-contador'), 10) || 0;
                    const sufixo = elemento.getAttribute('data-sufixo') || '';
                    const inicio = window.performance.now();
                    const duracao = 900;

                    function animar(agora) {
                        const progresso = Math.min((agora - inicio) / duracao, 1);
                        const suavizado = 1 - Math.pow(1 - progresso, 3);

                        elemento.textContent = Math.round(alvo * suavizado) + sufixo;

                        if (progresso < 1) {
                            window.requestAnimationFrame(animar);
                        }
                    }

                    elemento.textContent = '0' + sufixo;
                    window.requestAnimationFrame(animar);
                    observadorContadores.unobserve(elemento);
                });
            }, {threshold: 0.4});

            contadores.forEach(function (contador) {
                observadorContadores.observe(contador);
            });
        }
    }

    // Áreas: clique no card inteiro, destaque por foco e prévia dos tópicos.
    const cardsArea = Array.from(document.querySelectorAll('[data-area-card]'));

    if (cardsArea.length > 0) {
        const previaAreas = document.querySelector('[data-areas-previa]');
        const previaDica = document.querySelector('[data-areas-previa-dica]');
        const previaConteudo = document.querySelector('[data-areas-previa-conteudo]');
        const previaNome = document.querySelector('[data-areas-previa-nome]');
        const previaTopicos = document.querySelector('[data-areas-previa-topicos]');

        function cardAreaAtivo() {
            return cardsArea.find(function (card) {
                return card.contains(document.activeElement);
            }) || cardsArea.find(function (card) {
                return card.matches(':hover');
            }) || null;
        }

        function atualizarPreviaAreas() {
            const ativo = cardAreaAtivo();

            cardsArea.forEach(function (card) {
                card.classList.toggle('is-destacada', card === ativo);
            });

            if (!previaAreas || !previaDica || !previaConteudo) {
                return;
            }

            if (!ativo) {
                previaDica.hidden = false;
                previaConteudo.hidden = true;

                return;
            }

            previaDica.hidden = true;
            previaConteudo.hidden = false;

            if (previaNome) {
                previaNome.textContent = ativo.getAttribute('data-area-nome') || '';
            }

            if (previaTopicos) {
                previaTopicos.textContent = '';

                (ativo.getAttribute('data-area-topicos') || '').split('|').forEach(function (topico) {
                    const nomeTopico = topico.trim();

                    if (nomeTopico === '') {
                        return;
                    }

                    const item = document.createElement('li');
                    item.textContent = nomeTopico;
                    previaTopicos.appendChild(item);
                });
            }
        }

        cardsArea.forEach(function (card) {
            card.addEventListener('mouseenter', atualizarPreviaAreas);
            card.addEventListener('mouseleave', atualizarPreviaAreas);
            card.addEventListener('focusin', atualizarPreviaAreas);
            card.addEventListener('focusout', function () {
                window.requestAnimationFrame(atualizarPreviaAreas);
            });

            card.addEventListener('click', function (evento) {
                if (evento.defaultPrevented || evento.button !== 0 || evento.ctrlKey || evento.metaKey || evento.shiftKey || evento.altKey) {
                    return;
                }

                if (evento.target instanceof Element && evento.target.closest('a, button, input, select, textarea, label')) {
                    return;
                }

                if (window.getSelection && String(window.getSelection()) !== '') {
                    return;
                }

                const link = card.querySelector('a[href]');

                if (link) {
                    window.location.assign(link.href);
                }
            });
        });
    }
});
