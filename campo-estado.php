<?php
require __DIR__ . '/guard.php';

/**
 * Aplica os atributos de acessibilidade de acordo com o erro do campo.
 */
function estado_campo(array $erros, string $campo, string $id): string
{
    $tem_erro = isset($erros[$campo]);
    $referencias = $tem_erro ? [$id . '-erro'] : [$id . '-ajuda'];

    return ($tem_erro ? ' aria-invalid="true"' : '')
        . ' aria-describedby="' . e(implode(' ', $referencias)) . '"';
}
