<?php
declare(strict_types=1);

/**
 * Dados fictícios do protótipo. Serão substituídos por consultas ao banco em F4.
 *
 * @return array<int, array<string, mixed>>
 */
function trilhas_com_atividades_exemplo(): array
{
    return [
        [
            'id' => 1,
            'nome' => 'Desenvolvimento Web',
            'nivel' => 'Iniciante',
            'area_id' => 1,
            'area_nome' => 'Desenvolvimento de software',
            'descricao' => 'Aprenda a criar páginas para a web do zero, usando HTML, CSS e JavaScript.',
            'atividades' => [
                [
                    'id' => 1,
                    'posicao' => 1,
                    'titulo' => 'Fundamentos da tecnologia',
                    'descricao' => 'Descubra o que é tecnologia e como ela está presente no seu dia a dia.',
                    'concluida' => true,
                ],
                [
                    'id' => 2,
                    'posicao' => 2,
                    'titulo' => 'Introdução à programação',
                    'descricao' => 'Entenda o que é um algoritmo e comece a pensar como um programador.',
                    'concluida' => true,
                ],
                [
                    'id' => 3,
                    'posicao' => 3,
                    'titulo' => 'HTML',
                    'descricao' => 'Estruture páginas com títulos, textos, listas e links.',
                    'concluida' => false,
                ],
                [
                    'id' => 4,
                    'posicao' => 4,
                    'titulo' => 'CSS',
                    'descricao' => 'Deixe as páginas mais bonitas com cores, espaçamentos e layouts.',
                    'concluida' => false,
                ],
                [
                    'id' => 5,
                    'posicao' => 5,
                    'titulo' => 'JavaScript',
                    'descricao' => 'Adicione interações e respostas às ações de quem usa a página.',
                    'concluida' => false,
                ],
                [
                    'id' => 6,
                    'posicao' => 6,
                    'titulo' => 'Primeiro projeto web',
                    'descricao' => 'Reúna tudo o que aprendeu e crie sua primeira página completa.',
                    'concluida' => false,
                ],
            ],
        ],
    ];
}

/**
 * Busca uma trilha fictícia (com atividades ordenadas) pelo identificador.
 *
 * @return array<string, mixed>|null
 */
function trilha_com_atividades_por_id(int $id): ?array
{
    foreach (trilhas_com_atividades_exemplo() as $trilha) {
        if ($trilha['id'] === $id) {
            usort($trilha['atividades'], function (array $a, array $b): int {
                return $a['posicao'] <=> $b['posicao'];
            });

            return $trilha;
        }
    }

    return null;
}

/**
 * Calcula o resumo de progresso de uma trilha fictícia.
 *
 * @param array<string, mixed> $trilha
 * @return array{total: int, concluidas: int, pendentes: int, percentual: int}
 */
function calcular_progresso_atividades(array $trilha): array
{
    $total = count($trilha['atividades']);
    $concluidas = count(atividades_concluidas($trilha));

    return [
        'total' => $total,
        'concluidas' => $concluidas,
        'pendentes' => $total - $concluidas,
        'percentual' => $total > 0 ? (int) round(($concluidas / $total) * 100) : 0,
    ];
}

/**
 * Lista as atividades concluídas de uma trilha fictícia.
 *
 * @param array<string, mixed> $trilha
 * @return array<int, array<string, mixed>>
 */
function atividades_concluidas(array $trilha): array
{
    return array_values(array_filter($trilha['atividades'], function (array $atividade): bool {
        return !empty($atividade['concluida']);
    }));
}

/**
 * Lista as atividades pendentes de uma trilha fictícia.
 *
 * @param array<string, mixed> $trilha
 * @return array<int, array<string, mixed>>
 */
function atividades_pendentes(array $trilha): array
{
    return array_values(array_filter($trilha['atividades'], function (array $atividade): bool {
        return empty($atividade['concluida']);
    }));
}
