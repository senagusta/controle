<?php
declare(strict_types=1);

/**
 * Centraliza a criação e o reuso da conexão PDO.
 */
final class Conexao
{
    private static ?PDO $pdo = null;

    /**
     * Retorna a conexão PDO do sistema, reutilizada durante a requisição.
     */
    public static function obter(?array $config = null): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        if ($config === null) {
            $config = require dirname(__DIR__) . '/config/config.php';
        }

        $banco = $config['banco'] ?? [];

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            (string) ($banco['host'] ?? '127.0.0.1'),
            (int) ($banco['porta'] ?? 3306),
            (string) ($banco['nome'] ?? ''),
            (string) ($banco['charset'] ?? 'utf8mb4')
        );

        try {
            self::$pdo = new PDO($dsn, (string) ($banco['usuario'] ?? ''), (string) ($banco['senha'] ?? ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $erro) {
            error_log('TechPath: falha ao conectar ao banco de dados: ' . $erro->getMessage());
            http_response_code(500);
            exit('Não foi possível conectar ao banco de dados. Tente novamente mais tarde.');
        }

        return self::$pdo;
    }

    /**
     * Substitui a conexão (útil em testes); use null para limpar.
     */
    public static function definir(?PDO $pdo): void
    {
        self::$pdo = $pdo;
    }
}
