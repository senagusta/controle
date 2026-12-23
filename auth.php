<?php
declare(strict_types=1);

/**
 * Hash fictício usado para manter o tempo de resposta parecido quando o e-mail não existe.
 */
const AUTH_HASH_FICTICIO = '$2y$10$OBUru.zf73D1H6dkpxaVXu7Z520AplOCR42qCfHGYMziDrw3rKko6';

/**
 * Indica se existe uma sessão autenticada.
 */
function usuario_logado(): bool
{
    return isset($_SESSION['usuario_id']) && (int) $_SESSION['usuario_id'] > 0;
}

/**
 * Dados básicos do usuário autenticado.
 *
 * @return array{id: int, nome: string, email: string}|null
 */
function usuario_atual(): ?array
{
    if (!usuario_logado()) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['usuario_id'],
        'nome' => (string) ($_SESSION['usuario_nome'] ?? ''),
        'email' => (string) ($_SESSION['usuario_email'] ?? ''),
    ];
}

/**
 * Protege uma página interna: sem sessão, envia ao login e guarda o destino.
 */
function exigir_login(): void
{
    if (usuario_logado()) {
        return;
    }

    $destino = $_SERVER['REQUEST_URI'] ?? '';

    if (
        is_string($destino)
        && $destino !== ''
        && $destino[0] === '/'
        && preg_match('/[\r\n]/', $destino) !== 1
    ) {
        $_SESSION['destino_apos_login'] = $destino;
    }

    flash('info', 'Entre para continuar.');
    redirecionar('index.php?pagina=login');
}

/**
 * Destino interno salvo antes do login, com fallback para o painel.
 */
function destino_apos_login(): string
{
    $destino = $_SESSION['destino_apos_login'] ?? '';
    unset($_SESSION['destino_apos_login']);

    if (
        is_string($destino)
        && $destino !== ''
        && $destino[0] === '/'
        && preg_match('/[\r\n]/', $destino) !== 1
    ) {
        return $destino;
    }

    return 'index.php?pagina=painel';
}

/**
 * Confere e-mail e senha e, se corretos, inicia a sessão.
 */
function autenticar(string $email, string $senha): bool
{
    $consulta = db()->prepare(
        'SELECT id, nome, email, senha_hash FROM usuarios WHERE email = :email LIMIT 1'
    );
    $consulta->execute([':email' => $email]);
    $usuario = $consulta->fetch();

    $hash = is_array($usuario) ? (string) $usuario['senha_hash'] : AUTH_HASH_FICTICIO;

    if (!password_verify($senha, $hash) || !is_array($usuario)) {
        return false;
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }

    $_SESSION['usuario_id'] = (int) $usuario['id'];
    $_SESSION['usuario_nome'] = (string) $usuario['nome'];
    $_SESSION['usuario_email'] = (string) $usuario['email'];

    return true;
}

/**
 * Valida e processa o formulário de login.
 *
 * @param array<string, mixed> $dados
 * @return array{sucesso: bool, erros: array<string, string>, valores: array<string, string>}
 */
function processar_login(array $dados): array
{
    $email = isset($dados['email']) && is_string($dados['email'])
        ? strtolower(trim($dados['email']))
        : '';
    $senha = isset($dados['senha']) && is_string($dados['senha']) ? $dados['senha'] : '';

    $erros = [];

    if ($email === '') {
        $erros['email'] = 'Informe seu e-mail.';
    } elseif (mb_strlen($email) > 120 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erros['email'] = 'Digite um e-mail válido, como nome@exemplo.com.';
    }

    if ($senha === '') {
        $erros['senha'] = 'Informe sua senha.';
    }

    if ($erros !== []) {
        return [
            'sucesso' => false,
            'erros' => $erros,
            'valores' => ['email' => $email],
        ];
    }

    if (!autenticar($email, $senha)) {
        $erros['geral'] = 'E-mail ou senha inválidos.';
    }

    return [
        'sucesso' => $erros === [],
        'erros' => $erros,
        'valores' => ['email' => $email],
    ];
}

/**
 * Verifica se um e-mail já está cadastrado.
 */
function email_em_uso(string $email): bool
{
    $consulta = db()->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
    $consulta->execute([':email' => $email]);

    return $consulta->fetchColumn() !== false;
}

/**
 * Valida e grava um novo usuário.
 *
 * @param array<string, mixed> $dados
 * @return array{sucesso: bool, erros: array<string, string>, valores: array<string, string>}
 */
function processar_cadastro(array $dados): array
{
    $nome = isset($dados['nome']) && is_string($dados['nome']) ? trim($dados['nome']) : '';
    $email = isset($dados['email']) && is_string($dados['email'])
        ? strtolower(trim($dados['email']))
        : '';
    $senha = isset($dados['senha']) && is_string($dados['senha']) ? $dados['senha'] : '';
    $confirmacao = isset($dados['senha_confirmacao']) && is_string($dados['senha_confirmacao'])
        ? $dados['senha_confirmacao']
        : '';

    $erros = [];
    $tamanho_nome = mb_strlen($nome);

    if ($tamanho_nome < 3 || $tamanho_nome > 80) {
        $erros['nome'] = 'O nome precisa ter entre 3 e 80 caracteres.';
    }

    if ($email === '') {
        $erros['email'] = 'Informe seu e-mail.';
    } elseif (mb_strlen($email) > 120 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erros['email'] = 'Digite um e-mail válido, como nome@exemplo.com.';
    } elseif (email_em_uso($email)) {
        $erros['email'] = 'Este e-mail já está cadastrado.';
    }

    $tamanho_senha = strlen($senha);

    if ($tamanho_senha < 8 || $tamanho_senha > 72) {
        $erros['senha'] = 'A senha precisa ter entre 8 e 72 caracteres.';
    }

    if ($confirmacao !== $senha) {
        $erros['senha_confirmacao'] = 'As senhas não coincidem.';
    }

    $valores = ['nome' => $nome, 'email' => $email];

    if ($erros !== []) {
        return ['sucesso' => false, 'erros' => $erros, 'valores' => $valores];
    }

    try {
        $insercao = db()->prepare(
            'INSERT INTO usuarios (nome, email, senha_hash) VALUES (:nome, :email, :senha_hash)'
        );
        $insercao->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
        ]);
    } catch (PDOException $erro) {
        error_log('TechPath: falha ao cadastrar usuário: ' . $erro->getMessage());

        if ($erro->getCode() === '23000') {
            $erros['email'] = 'Este e-mail já está cadastrado.';
        } else {
            $erros['geral'] = 'Não foi possível criar sua conta agora. Tente novamente.';
        }

        return ['sucesso' => false, 'erros' => $erros, 'valores' => $valores];
    }

    return ['sucesso' => true, 'erros' => [], 'valores' => $valores];
}

/**
 * Encerra a sessão e remove o cookie correspondente.
 */
function encerrar_sessao(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parametros = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $parametros['path'],
            'domain' => $parametros['domain'],
            'secure' => (bool) $parametros['secure'],
            'httponly' => (bool) $parametros['httponly'],
            'samesite' => $parametros['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}
