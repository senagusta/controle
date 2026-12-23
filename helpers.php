<?php
declare(strict_types=1);

/**
 * Escapa qualquer valor antes de exibi-lo no HTML.
 */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redireciona o navegador e encerra a requisição.
 */
function redirecionar(string $caminho): never
{
    $caminho = str_replace(["\r", "\n"], '', $caminho);
    header('Location: ' . $caminho, true, 302);
    exit;
}

/**
 * Converte um texto com uma entrada por linha em uma lista limpa.
 *
 * @return array<int, string>
 */
function texto_em_lista(string $texto): array
{
    $linhas = preg_split('/\r\n|\r|\n/', $texto);

    if ($linhas === false) {
        return [];
    }

    return array_values(array_filter(array_map('trim', $linhas), static function (string $linha): bool {
        return $linha !== '';
    }));
}

/**
 * Converte um texto separado por vírgulas em uma lista limpa.
 *
 * @return array<int, string>
 */
function texto_em_virgulas(string $texto): array
{
    return texto_em_lista(str_replace(',', "\n", $texto));
}

/**
 * Inicia a sessão com cookie seguro (httponly e samesite=Lax).
 */
function iniciar_sessao(array $config): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $sessao = $config['sessao'] ?? [];
    $nome = isset($sessao['nome']) && is_string($sessao['nome']) && $sessao['nome'] !== ''
        ? $sessao['nome']
        : 'techpath_sessao';

    session_name($nome);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Lê um campo de formulário POST como texto.
 */
function campo_post(string $nome): string
{
    $valor = $_POST[$nome] ?? '';

    return is_string($valor) ? $valor : '';
}

/**
 * Lê um campo de texto de um array de dados (formulários de gestão), aparando espaços.
 */
function valor_texto(array $dados, string $campo): string
{
    $valor = $dados[$campo] ?? '';

    return is_string($valor) ? trim($valor) : '';
}

/**
 * Formata um timestamp do banco para exibição em português.
 */
function formatar_datahora(string $valor): string
{
    $timestamp = strtotime($valor);

    return $timestamp === false ? $valor : date('d/m/Y H:i', $timestamp);
}

/**
 * Gera (ou reutiliza) o token CSRF da sessão.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Campo oculto com o token CSRF para formulários.
 */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Confere se o token enviado no POST é válido.
 */
function csrf_valido(): bool
{
    $enviado = campo_post('csrf_token');
    $esperado = $_SESSION['csrf_token'] ?? '';

    return is_string($esperado)
        && $esperado !== ''
        && $enviado !== ''
        && hash_equals($esperado, $enviado);
}

/**
 * Guarda uma mensagem flash para ser exibida na próxima página.
 */
function flash(string $tipo, string $mensagem): void
{
    $tipos = ['sucesso', 'erro', 'info'];

    $_SESSION['flash'] = [
        'tipo' => in_array($tipo, $tipos, true) ? $tipo : 'info',
        'mensagem' => $mensagem,
    ];
}

/**
 * Recupera e remove a mensagem flash da sessão.
 *
 * @return array{tipo: string, mensagem: string}|null
 */
function flash_obter(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    if (!is_array($flash) || !isset($flash['tipo'], $flash['mensagem'])) {
        return null;
    }

    $tipo = (string) $flash['tipo'];

    return [
        'tipo' => in_array($tipo, ['sucesso', 'erro', 'info'], true) ? $tipo : 'info',
        'mensagem' => (string) $flash['mensagem'],
    ];
}
