<?php
declare(strict_types=1);

/**
 * Dados fictícios do protótipo. Serão substituídos por consultas ao banco em F2.
 *
 * @return array<int, array<string, mixed>>
 */
function areas_exemplo(): array
{
    return [
        [
            'id' => 1,
            'icone' => '&lt;/&gt;',
            'nome' => 'Desenvolvimento de software',
            'descricao' => 'Crie programas, sites e aplicativos, transformando ideias em soluções com lógica e código.',
            'paragrafos' => [
                'Desenvolvimento de software é a área em que pessoas criam programas, sites e aplicativos. Você aprende a transformar ideias em soluções usando lógica e código, passo a passo.',
                'É uma área para quem gosta de resolver problemas, testar ideias e ver o resultado funcionando na tela. Não é preciso saber programar antes de começar.',
            ],
            'aprendizados' => [
                'Criar algoritmos simples e organizados',
                'Entender como sites e aplicativos funcionam',
                'Dar os primeiros passos em linguagens de programação',
            ],
            'badge' => 'Mais procurada',
            'classe_badge' => '',
            'topicos' => ['Lógica', 'Sites', 'Aplicativos'],
        ],
        [
            'id' => 2,
            'icone' => '{ }',
            'nome' => 'Engenharia de dados',
            'descricao' => 'Aprenda a organizar, entender e usar grandes quantidades de informação para tomar decisões.',
            'paragrafos' => [
                'Engenharia de dados é a área que organiza e prepara informações para que possam ser usadas com segurança e eficiência. Você aprende a coletar, guardar e cuidar dos dados.',
                'Quem trabalha nessa área ajuda empresas e projetos a tomar decisões melhores, entendendo o que os dados mostram.',
            ],
            'aprendizados' => [
                'Organizar informações em bancos de dados',
                'Entender o caminho dos dados até uma análise',
                'Cuidar da qualidade e da segurança das informações',
            ],
            'badge' => 'Em alta',
            'classe_badge' => '',
            'topicos' => ['Dados', 'Organização', 'Análise'],
        ],
        [
            'id' => 3,
            'icone' => 'IA',
            'nome' => 'Inteligência artificial',
            'descricao' => 'Descubra como os computadores aprendem com exemplos e ajudam a resolver problemas.',
            'paragrafos' => [
                'Inteligência artificial é a área que cria sistemas capazes de aprender com exemplos e ajudar a resolver problemas. Você conhece como máquinas reconhecem padrões e tomam decisões.',
                'É uma área que mistura criatividade, lógica e responsabilidade para usar a tecnologia de forma útil e segura.',
            ],
            'aprendizados' => [
                'Entender o que é um modelo de aprendizado',
                'Reconhecer exemplos de IA no dia a dia',
                'Pensar em usos responsáveis da tecnologia',
            ],
            'badge' => 'Novo',
            'classe_badge' => 'badge--aviso',
            'topicos' => ['IA', 'Aprendizado', 'Tecnologia'],
        ],
        [
            'id' => 4,
            'icone' => '&#128274;',
            'nome' => 'Cibersegurança',
            'descricao' => 'Entenda como proteger senhas, contas e sistemas contra acessos indevidos.',
            'paragrafos' => [
                'Cibersegurança é a área que protege computadores, contas e informações contra acessos indevidos. Você aprende a identificar riscos e criar hábitos mais seguros.',
                'É importante para pessoas, escolas e empresas que usam a internet todos os dias.',
            ],
            'aprendizados' => [
                'Criar senhas fortes e proteger contas',
                'Reconhecer golpes e mensagens suspeitas',
                'Entender como sistemas são protegidos',
            ],
            'badge' => 'Essencial',
            'classe_badge' => 'badge--sucesso',
            'topicos' => ['Segurança', 'Privacidade', 'Redes'],
        ],
        [
            'id' => 5,
            'icone' => '&#9654;',
            'nome' => 'Desenvolvimento de jogos',
            'descricao' => 'Crie personagens, cenários e desafios que transformam ideias em jogos.',
            'paragrafos' => [
                'Desenvolvimento de jogos é a área que transforma ideias em experiências divertidas. Você aprende sobre personagens, cenários, regras e programação.',
                'É um caminho que mistura tecnologia, arte e criatividade para criar jogos que outras pessoas podem jogar.',
            ],
            'aprendizados' => [
                'Planejar a ideia e as regras de um jogo',
                'Criar personagens e cenários',
                'Programar interações e desafios',
            ],
            'badge' => 'Criativo',
            'classe_badge' => '',
            'topicos' => ['Jogos', 'Criatividade', 'Programação'],
        ],
        [
            'id' => 6,
            'icone' => '&#8644;',
            'nome' => 'Redes de computadores',
            'descricao' => 'Conheça como computadores, celulares e servidores conversam e compartilham dados.',
            'paragrafos' => [
                'Redes de computadores é a área que conecta aparelhos para que possam trocar informações. Você aprende como a internet e as comunicações funcionam.',
                'É uma área importante para manter escolas, empresas e casas conectadas com segurança.',
            ],
            'aprendizados' => [
                'Entender como a internet conecta aparelhos',
                'Conhecer os principais tipos de rede',
                'Identificar problemas simples de conexão',
            ],
            'badge' => 'Fundamental',
            'classe_badge' => '',
            'topicos' => ['Redes', 'Internet', 'Servidores'],
        ],
    ];
}

/**
 * Busca uma área fictícia pelo identificador.
 *
 * @return array<string, mixed>|null
 */
function area_por_id(int $id): ?array
{
    foreach (areas_exemplo() as $area) {
        if ($area['id'] === $id) {
            return $area;
        }
    }

    return null;
}
