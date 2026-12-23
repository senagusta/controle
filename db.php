<?php
declare(strict_types=1);

require_once __DIR__ . '/Conexao.php';

/**
 * Fachada de compatibilidade: retorna a conexão PDO do sistema.
 */
function db(): PDO
{
    return Conexao::obter();
}