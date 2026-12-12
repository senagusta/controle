-- TechPath — dados iniciais
-- Execute com: mysql -u root controle < database/seed.sql
-- O banco guarda apenas o hash da senha; a senha não é versionada.

USE controle;

-- Usuário padrão de acesso
-- E-mail: admin@controle.com.br
INSERT INTO usuarios (id, nome, email, senha_hash)
VALUES (
    1,
    'Administrador',
    'admin@controle.com.br',
    '$2y$10$vsQ5klGEEUoO78b6sYjR8OthhKMrgcdynDwPoVfRO/c31ygaXRn0u'
)
ON DUPLICATE KEY UPDATE
    nome = VALUES(nome),
    senha_hash = VALUES(senha_hash);

-- Áreas de tecnologia
INSERT INTO areas (id, nome, resumo, descricao, icone, badge, classe_badge, aprendizados, topicos)
VALUES
    (
        1,
        'Desenvolvimento de software',
        'Crie programas, sites e aplicativos, transformando ideias em soluções com lógica e código.',
        'Desenvolvimento de software é a área em que pessoas criam programas, sites e aplicativos. Você aprende a transformar ideias em soluções usando lógica e código, passo a passo.\n\nÉ uma área para quem gosta de resolver problemas, testar ideias e ver o resultado funcionando na tela. Não é preciso saber programar antes de começar.',
        '</>',
        'Mais procurada',
        '',
        'Criar algoritmos simples e organizados\nEntender como sites e aplicativos funcionam\nDar os primeiros passos em linguagens de programação',
        'Lógica,Sites,Aplicativos'
    ),
    (
        2,
        'Engenharia de dados',
        'Aprenda a organizar, entender e usar grandes quantidades de informação para tomar decisões.',
        'Engenharia de dados é a área que organiza e prepara informações para que possam ser usadas com segurança e eficiência. Você aprende a coletar, guardar e cuidar dos dados.\n\nQuem trabalha nessa área ajuda empresas e projetos a tomar decisões melhores, entendendo o que os dados mostram.',
        '{ }',
        'Em alta',
        '',
        'Organizar informações em bancos de dados\nEntender o caminho dos dados até uma análise\nCuidar da qualidade e da segurança das informações',
        'Dados,Organização,Análise'
    ),
    (
        3,
        'Inteligência artificial',
        'Descubra como os computadores aprendem com exemplos e ajudam a resolver problemas.',
        'Inteligência artificial é a área que cria sistemas capazes de aprender com exemplos e ajudar a resolver problemas. Você conhece como máquinas reconhecem padrões e tomam decisões.\n\nÉ uma área que mistura criatividade, lógica e responsabilidade para usar a tecnologia de forma útil e segura.',
        'IA',
        'Novo',
        'badge--aviso',
        'Entender o que é um modelo de aprendizado\nReconhecer exemplos de IA no dia a dia\nPensar em usos responsáveis da tecnologia',
        'IA,Aprendizado,Tecnologia'
    ),
    (
        4,
        'Cibersegurança',
        'Entenda como proteger senhas, contas e sistemas contra acessos indevidos.',
        'Cibersegurança é a área que protege computadores, contas e informações contra acessos indevidos. Você aprende a identificar riscos e criar hábitos mais seguros.\n\nÉ importante para pessoas, escolas e empresas que usam a internet todos os dias.',
        '🔒',
        'Essencial',
        'badge--sucesso',
        'Criar senhas fortes e proteger contas\nReconhecer golpes e mensagens suspeitas\nEntender como sistemas são protegidos',
        'Segurança,Privacidade,Redes'
    ),
    (
        5,
        'Desenvolvimento de jogos',
        'Crie personagens, cenários e desafios que transformam ideias em jogos.',
        'Desenvolvimento de jogos é a área que transforma ideias em experiências divertidas. Você aprende sobre personagens, cenários, regras e programação.\n\nÉ um caminho que mistura tecnologia, arte e criatividade para criar jogos que outras pessoas podem jogar.',
        '▶',
        'Criativo',
        '',
        'Planejar a ideia e as regras de um jogo\nCriar personagens e cenários\nProgramar interações e desafios',
        'Jogos,Criatividade,Programação'
    ),
    (
        6,
        'Redes de computadores',
        'Conheça como computadores, celulares e servidores conversam e compartilham dados.',
        'Redes de computadores é a área que conecta aparelhos para que possam trocar informações. Você aprende como a internet e as comunicações funcionam.\n\nÉ uma área importante para manter escolas, empresas e casas conectadas com segurança.',
        '⇄',
        'Fundamental',
        '',
        'Entender como a internet conecta aparelhos\nConhecer os principais tipos de rede\nIdentificar problemas simples de conexão',
        'Redes,Internet,Servidores'
    )
ON DUPLICATE KEY UPDATE
    nome = VALUES(nome),
    resumo = VALUES(resumo),
    descricao = VALUES(descricao),
    icone = VALUES(icone),
    badge = VALUES(badge),
    classe_badge = VALUES(classe_badge),
    aprendizados = VALUES(aprendizados),
    topicos = VALUES(topicos);

-- Trilhas
INSERT INTO trilhas (id, area_id, nome, descricao, nivel, duracao, icone, tags)
VALUES
    (1, 1, 'Desenvolvimento Web', 'Aprenda a criar páginas para a web do zero, usando HTML, CSS e JavaScript.', 'iniciante', '6 semanas', '</>', 'HTML,CSS,JavaScript'),
    (2, 1, 'Lógica de Programação', 'Aprenda a pensar de forma organizada para resolver problemas com passos claros.', 'iniciante', '5 semanas', '{ }', 'Lógica,Algoritmos,Exercícios'),
    (3, 1, 'Python para Iniciantes', 'Dê seus primeiros passos na linguagem Python criando programas simples e úteis.', 'iniciante', '7 semanas', '🐍', 'Python,Automação,Lógica'),
    (4, 2, 'Dados e Estatística', 'Aprenda a organizar informações, fazer contas e transformar dados em conclusões.', 'intermediario', '6 semanas', '📊', 'Dados,Planilhas,Análise'),
    (5, 3, 'IA para o dia a dia', 'Entenda como a inteligência artificial funciona e crie seu primeiro modelo com exemplos.', 'intermediario', '5 semanas', '🤖', 'IA,Modelos,Ética'),
    (6, 4, 'Segurança Digital', 'Proteja suas contas, reconheça golpes e navegue com mais segurança.', 'iniciante', '4 semanas', '🔒', 'Senhas,Privacidade,Golpes'),
    (7, 5, 'Criação de Jogos 2D', 'Planeje personagens, cenários e desafios para criar seu primeiro jogo 2D.', 'avancado', '8 semanas', '🎮', 'Jogos,Criatividade,Programação'),
    (8, 6, 'Redes e Internet', 'Descubra como celulares, computadores e servidores se conectam pela internet.', 'iniciante', '5 semanas', '🌐', 'Redes,Internet,Wi-Fi')
ON DUPLICATE KEY UPDATE
    area_id = VALUES(area_id),
    nome = VALUES(nome),
    descricao = VALUES(descricao),
    nivel = VALUES(nivel),
    duracao = VALUES(duracao),
    icone = VALUES(icone),
    tags = VALUES(tags);

-- Atividades de cada trilha, na ordem de aprendizagem
INSERT INTO atividades (id, trilha_id, posicao, titulo, descricao)
VALUES
    (1, 1, 1, 'Fundamentos da tecnologia', 'Descubra o que é tecnologia e como ela está presente no seu dia a dia.'),
    (2, 1, 2, 'Introdução à programação', 'Entenda o que é um algoritmo e comece a pensar como um programador.'),
    (3, 1, 3, 'HTML', 'Estruture páginas com títulos, textos, listas e links.'),
    (4, 1, 4, 'CSS', 'Deixe as páginas mais bonitas com cores, espaçamentos e layouts.'),
    (5, 1, 5, 'JavaScript', 'Adicione interações e respostas às ações de quem usa a página.'),
    (6, 1, 6, 'Primeiro projeto web', 'Reúna tudo o que aprendeu e crie sua primeira página completa.'),
    (7, 2, 1, 'O que é lógica', 'Entenda como organizar ideias em passos claros.'),
    (8, 2, 2, 'Sequência de passos', 'Monte instruções na ordem certa para resolver um problema.'),
    (9, 2, 3, 'Tomada de decisão', 'Use condições para escolher caminhos diferentes.'),
    (10, 2, 4, 'Repetições', 'Descubra como repetir ações sem escrever tudo de novo.'),
    (11, 2, 5, 'Algoritmos do dia a dia', 'Reconheça algoritmos em tarefas simples da rotina.'),
    (12, 2, 6, 'Desafio final de lógica', 'Junte tudo o que aprendeu e resolva um desafio completo.'),
    (13, 3, 1, 'Conhecendo o Python', 'Entenda para que serve o Python e prepare seu ambiente de estudos.'),
    (14, 3, 2, 'Variáveis e tipos', 'Guarde textos, números e resultados em variáveis.'),
    (15, 3, 3, 'Decisões com if', 'Faça o programa escolher caminhos conforme as condições.'),
    (16, 3, 4, 'Repetições com for e while', 'Automatize tarefas que se repetem.'),
    (17, 3, 5, 'Listas e funções', 'Organize vários dados e reaproveite trechos de código.'),
    (18, 3, 6, 'Mini projeto: calculadora', 'Crie uma calculadora simples para usar no terminal.'),
    (19, 4, 1, 'O que são dados', 'Descubra como informações do dia a dia viram dados organizados.'),
    (20, 4, 2, 'Planilhas na prática', 'Organize linhas, colunas e fórmulas em uma planilha.'),
    (21, 4, 3, 'Médias e porcentagens', 'Use contas simples para resumir e comparar informações.'),
    (22, 4, 4, 'Gráficos que contam histórias', 'Escolha o gráfico certo para mostrar o que os dados dizem.'),
    (23, 4, 5, 'Qualidade dos dados', 'Aprenda a encontrar informações incompletas ou repetidas.'),
    (24, 4, 6, 'Mini projeto: painel de dados', 'Reúna os aprendizados e monte um painel simples de acompanhamento.'),
    (25, 5, 1, 'IA no dia a dia', 'Reconheça onde a inteligência artificial já está presente.'),
    (26, 5, 2, 'Como uma máquina aprende', 'Entenda o papel dos exemplos e dos padrões no aprendizado.'),
    (27, 5, 3, 'Exemplos e padrões', 'Separe exemplos para ensinar e testar um modelo.'),
    (28, 5, 4, 'Treinando um modelo simples', 'Crie um classificador com uma ferramenta visual.'),
    (29, 5, 5, 'IA com responsabilidade', 'Pense em privacidade, preconceito e uso consciente da tecnologia.'),
    (30, 5, 6, 'Mini projeto: classificador', 'Monte um modelo que reconheça imagens ou textos simples.'),
    (31, 6, 1, 'Senhas fortes', 'Crie senhas difíceis de adivinhar e fáceis de lembrar.'),
    (32, 6, 2, 'Autenticação em dois fatores', 'Adicione uma segunda proteção às suas contas.'),
    (33, 6, 3, 'Golpes e mensagens suspeitas', 'Aprenda a identificar pedidos e links perigosos.'),
    (34, 6, 4, 'Privacidade nas redes', 'Revise o que você compartilha e com quem compartilha.'),
    (35, 6, 5, 'Links e downloads seguros', 'Crie hábitos para baixar e acessar conteúdos com segurança.'),
    (36, 6, 6, 'Mini projeto: guia de segurança', 'Monte um guia com dicas para proteger sua família e seus amigos.'),
    (37, 7, 1, 'Ideia e regras do jogo', 'Defina o objetivo, as regras e o que torna seu jogo divertido.'),
    (38, 7, 2, 'Personagens e cenários', 'Crie os personagens e o visual do mundo do jogo.'),
    (39, 7, 3, 'Movimento e colisões', 'Faça personagens se movimentarem e interagirem com objetos.'),
    (40, 7, 4, 'Pontuação e desafios', 'Crie metas, pontos e níveis para manter o jogo interessante.'),
    (41, 7, 5, 'Sons e efeitos', 'Adicione sons e efeitos visuais para dar vida ao jogo.'),
    (42, 7, 6, 'Testes com jogadores', 'Peça para outras pessoas jogarem e anote o que pode melhorar.'),
    (43, 7, 7, 'Mini projeto: jogo 2D', 'Finalize e apresente seu primeiro jogo completo.'),
    (44, 8, 1, 'O que é uma rede', 'Entenda como aparelhos trocam informações entre si.'),
    (45, 8, 2, 'Como a internet chega até você', 'Acompanhe o caminho dos dados até a sua casa ou escola.'),
    (46, 8, 3, 'Endereços IP e DNS', 'Descubra como os aparelhos encontram sites na internet.'),
    (47, 8, 4, 'Wi-Fi e cabos', 'Compare conexões sem fio e com fio no dia a dia.'),
    (48, 8, 5, 'Segurança em redes', 'Aprenda cuidados ao usar redes públicas e compartilhadas.'),
    (49, 8, 6, 'Mini projeto: mapa da sua rede', 'Desenhe os aparelhos e conexões que fazem parte da sua rotina.')
ON DUPLICATE KEY UPDATE
    trilha_id = VALUES(trilha_id),
    posicao = VALUES(posicao),
    titulo = VALUES(titulo),
    descricao = VALUES(descricao);

-- Progresso fictício do usuário padrão (mesmo cenário do protótipo do painel)
INSERT IGNORE INTO usuario_trilhas (usuario_id, trilha_id)
VALUES (1, 1), (1, 2);

INSERT IGNORE INTO atividades_concluidas (usuario_id, atividade_id)
VALUES
    (1, 1),
    (1, 2),
    (1, 7),
    (1, 8),
    (1, 9),
    (1, 10),
    (1, 11),
    (1, 12);
