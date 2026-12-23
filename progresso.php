<?php
declare(strict_types=1);

/**
 * Lista apenas as trilhas iniciadas pelo estudante, com as atividades.
 *
 * @return array<int, array<string, mixed>>
 */
function trilhas_iniciadas(int $usuario_id): array
{
    return array_values(array_filter(
        trilhas_disponiveis($usuario_id),
        static function (array $trilha): bool {
            return !empty($trilha['iniciada']);
        }
    ));
}

/**
 * Retorna a primeira atividade não concluída, na ordem da posição.
 *
 * @param array<string, mixed> $trilha
 * @return array<string, mixed>|null
 */
function proxima_atividade_pendente(array $trilha): ?array
{
    $atividades = $trilha['atividades'] ?? [];

    usort($atividades, function (array $a, array $b): int {
        return ($a['posicao'] ?? 0) <=> ($b['posicao'] ?? 0);
    });

    foreach ($atividades as $atividade) {
        if (empty($atividade['concluida'])) {
            return $atividade;
        }
    }

    return null;
}

/**
 * Soma as métricas das trilhas iniciadas para o resumo do painel.
 *
 * @param array<int, array<string, mixed>> $trilhas
 * @return array{trilhas: int, total: int, concluidas: int, pendentes: int}
 */
function resumo_trilhas_iniciadas(array $trilhas): array
{
    $total = 0;
    $concluidas = 0;

    foreach ($trilhas as $trilha) {
        $progresso = calcular_progresso_atividades($trilha);
        $total += $progresso['total'];
        $concluidas += $progresso['concluidas'];
    }

    return [
        'trilhas' => count($trilhas),
        'total' => $total,
        'concluidas' => $concluidas,
        'pendentes' => $total - $concluidas,
    ];
}
