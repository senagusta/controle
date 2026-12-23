<?php
declare(strict_types=1);

/**
 * Lista os usuários cadastrados (gestão), sem expor o hash da senha.
 *
 * @return array<int, array<string, mixed>>
 */
function listar_usuarios(): array
{
    return db()->query(
        'SELECT id, nome, email, criado_em
         FROM usuarios
         ORDER BY id'
    )->fetchAll();
}

/**
 * Busca um usuário pelo identificador, com contagens do progresso.
 *
 * @return array<string, mixed>|null
 */
function usuario_por_id(int $id): ?array
{
    $consulta = db()->prepare(
        'SELECT id, nome, email, criado_em
         FROM usuarios
         WHERE id = :id
         LIMIT 1'
    );
    $consulta->execute([':id' => $id]);
    $usuario = $consulta->fetch();

    if ($usuario === false) {
        return null;
    }

    $consulta = db()->prepare('SELECT COUNT(*) FROM usuario_trilhas WHERE usuario_id = :id');
    $consulta->execute([':id' => $id]);
    $usuario['trilhas_iniciadas'] = (int) $consulta->fetchColumn();

    $consulta = db()->prepare('SELECT COUNT(*) FROM atividades_concluidas WHERE usuario_id = :id');
    $consulta->execute([':id' => $id]);
    $usuario['atividades_concluidas'] = (int) $consulta->fetchColumn();

    return $usuario;
}

/**
 * Verifica se um e-mail pertence a outro usuário (ignora o id informado).
 */
function email_em_uso_excluindo(string $email, int $id): bool
{
    $consulta = db()->prepare(
        'SELECT id FROM usuarios WHERE email = :email AND id <> :id LIMIT 1'
    );
    $consulta->execute([
        ':email' => $email,
        ':id' => $id,
    ]);

    return $consulta->fetchColumn() !== false;
}

/**
 * Valida e grava um usuário (criação quando id = 0; edição quando id > 0).
 *
 * Na edição, deixar a senha em branco mantém a senha atual.
 *
 * @param array<string, mixed> $dados
 * @return array{sucesso: bool, erros: array<string, string>, valores: array<string, string>, id: int|null}
 */
function processar_usuario(array $dados): array
{
    $id_recebido = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);
    $id = $id_recebido !== false && $id_recebido > 0 ? (int) $id_recebido : 0;

    $nome = valor_texto($dados, 'nome');
    $email = strtolower(valor_texto($dados, 'email'));
    $senha = is_string($dados['senha'] ?? '') ? (string) $dados['senha'] : '';
    $confirmacao = is_string($dados['senha_confirmacao'] ?? '') ? (string) $dados['senha_confirmacao'] : '';

    $erros = [];
    $tamanho_nome = mb_strlen($nome);

    if ($tamanho_nome < 3 || $tamanho_nome > 80) {
        $erros['nome'] = 'O nome precisa ter entre 3 e 80 caracteres.';
    }

    if ($email === '') {
        $erros['email'] = 'Informe um e-mail.';
    } elseif (mb_strlen($email) > 120 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erros['email'] = 'Digite um e-mail válido, como nome@exemplo.com.';
    } elseif (email_em_uso_excluindo($email, $id)) {
        $erros['email'] = 'Este e-mail já está cadastrado.';
    }

    if ($senha !== '' || $id === 0) {
        $tamanho_senha = strlen($senha);

        if ($tamanho_senha < 8 || $tamanho_senha > 72) {
            $erros['senha'] = 'A senha precisa ter entre 8 e 72 caracteres.';
        } elseif ($senha !== $confirmacao) {
            $erros['senha_confirmacao'] = 'As senhas não coincidem.';
        }
    }

    $valores = [
        'id' => (string) $id,
        'nome' => $nome,
        'email' => $email,
    ];

    if ($erros !== []) {
        return ['sucesso' => false, 'erros' => $erros, 'valores' => $valores, 'id' => null];
    }

    if ($id > 0 && usuario_por_id($id) === null) {
        return [
            'sucesso' => false,
            'erros' => ['geral' => 'Usuário não encontrado.'],
            'valores' => $valores,
            'id' => null,
        ];
    }

    try {
        if ($id > 0) {
            if ($senha !== '') {
                $consulta = db()->prepare(
                    'UPDATE usuarios
                     SET nome = :nome, email = :email, senha_hash = :senha_hash
                     WHERE id = :id'
                );
                $consulta->execute([
                    ':nome' => $nome,
                    ':email' => $email,
                    ':senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
                    ':id' => $id,
                ]);
            } else {
                $consulta = db()->prepare(
                    'UPDATE usuarios SET nome = :nome, email = :email WHERE id = :id'
                );
                $consulta->execute([
                    ':nome' => $nome,
                    ':email' => $email,
                    ':id' => $id,
                ]);
            }

            return ['sucesso' => true, 'erros' => [], 'valores' => $valores, 'id' => $id];
        }

        $insercao = db()->prepare(
            'INSERT INTO usuarios (nome, email, senha_hash)
             VALUES (:nome, :email, :senha_hash)'
        );
        $insercao->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
        ]);

        return [
            'sucesso' => true,
            'erros' => [],
            'valores' => $valores,
            'id' => (int) db()->lastInsertId(),
        ];
    } catch (PDOException $erro) {
        error_log('TechPath: falha ao salvar usuário: ' . $erro->getMessage());

        $mensagem = $erro->getCode() === '23000'
            ? 'Este e-mail já está cadastrado.'
            : 'Não foi possível salvar o usuário agora. Tente novamente.';

        return [
            'sucesso' => false,
            'erros' => ['geral' => $mensagem],
            'valores' => $valores,
            'id' => null,
        ];
    }
}

/**
 * Exclui um usuário pelo identificador; as vinculações são removidas por CASCADE.
 */
function excluir_usuario(int $id): bool
{
    $consulta = db()->prepare('DELETE FROM usuarios WHERE id = :id');
    $consulta->execute([':id' => $id]);

    return $consulta->rowCount() > 0;
}
