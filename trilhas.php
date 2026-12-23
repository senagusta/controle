<?php
declare(strict_types=1);

require_once __DIR__ . '/NivelTrilha.php';

/**
 * Lista os níveis de trilha aceitos pelo filtro do catálogo.
 *
 * @return array<string, string>
 */
function niveis_trilhas(): array
{
    return NivelTrilha::opcoes();
}

/**
 * Traduz a chave do nível para o texto exibido na interface.
 */
function rotulo_nivel_trilha(string $nivel_chave): string
{
    $nivel = NivelTrilha::de_valor($nivel_chave);

    return $nivel instanceof NivelTrilha ? $nivel->rotulo() : ucfirst($nivel_chave);
}

/**
 * Retorna a classe visual do selo de nível.
 */
function classe_nivel_trilha(string $nivel_chave): string
{
    $nivel = NivelTrilha::de_valor($nivel_chave);

    return $nivel instanceof NivelTrilha ? $nivel->classe_badge() : '';
}


/**
 * Lista as trilhas com a área, as atividades e o progresso do estudante.
 *
 * @return array<int, array<string, mixed>>
 */
function trilhas_disponiveis(int $usuario_id = 0): array
{
    $consulta = db()->query(
        'SELECT t.id, t.area_id, t.nome, t.descricao, t.nivel, t.duracao, t.icone, t.tags,
                a.nome AS area_nome
         FROM trilhas t
         INNER JOIN areas a ON a.id = t.area_id
         ORDER BY t.id'
    );

    $trilhas = [];

    foreach ($consulta->fetchAll() as $linha) {
        $nivel_chave = (string) $linha['nivel'];
        $id = (int) $linha['id'];

        $trilhas[$id] = [
            'id' => $id,
            'area_id' => (int) $linha['area_id'],
            'area_nome' => (string) $linha['area_nome'],
            'nome' => (string) $linha['nome'],
            'descricao' => (string) $linha['descricao'],
            'nivel' => rotulo_nivel_trilha($nivel_chave),
            'nivel_chave' => $nivel_chave,
            'duracao' => (string) $linha['duracao'],
            'icone' => (string) $linha['icone'],
            'tags' => texto_em_virgulas((string) $linha['tags']),
            'iniciada' => false,
            'atividades' => [],
        ];
    }

    if ($trilhas === []) {
        return [];
    }

    $consulta = db()->prepare(
        'SELECT a.id, a.trilha_id, a.posicao, a.titulo, a.descricao,
                CASE WHEN c.id IS NULL THEN 0 ELSE 1 END AS concluida
         FROM atividades a
         LEFT JOIN atividades_concluidas c
             ON c.atividade_id = a.id AND c.usuario_id = :usuario_id
         ORDER BY a.trilha_id, a.posicao'
    );
    $consulta->execute([':usuario_id' => $usuario_id]);

    foreach ($consulta->fetchAll() as $linha) {
        $trilha_id = (int) $linha['trilha_id'];

        if (!isset($trilhas[$trilha_id])) {
            continue;
        }

        $trilhas[$trilha_id]['atividades'][] = [
            'id' => (int) $linha['id'],
            'posicao' => (int) $linha['posicao'],
            'titulo' => (string) $linha['titulo'],
            'descricao' => (string) $linha['descricao'],
            'concluida' => (bool) $linha['concluida'],
        ];
    }

    if ($usuario_id > 0) {
        $consulta = db()->prepare(
            'SELECT trilha_id FROM usuario_trilhas WHERE usuario_id = :usuario_id'
        );
        $consulta->execute([':usuario_id' => $usuario_id]);

        foreach ($consulta->fetchAll() as $linha) {
            $trilha_id = (int) $linha['trilha_id'];

            if (isset($trilhas[$trilha_id])) {
                $trilhas[$trilha_id]['iniciada'] = true;
            }
        }
    }

    return array_values($trilhas);
}

/**
 * Busca uma trilha pelo identificador, com as atividades ordenadas.
 *
 * @return array<string, mixed>|null
 */
function trilha_por_id(int $id, int $usuario_id = 0): ?array
{
    foreach (trilhas_disponiveis($usuario_id) as $trilha) {
        if ($trilha['id'] === $id) {
            return $trilha;
        }
    }

    return null;
}

/**
 * Marca uma trilha como iniciada pelo estudante, sem duplicar o vínculo.
 *
 * @return bool true quando o vínculo foi criado agora.
 */
function iniciar_trilha(int $usuario_id, int $trilha_id): bool
{
    $consulta = db()->prepare(
        'INSERT IGNORE INTO usuario_trilhas (usuario_id, trilha_id)
         VALUES (:usuario_id, :trilha_id)'
    );
    $consulta->execute([
        ':usuario_id' => $usuario_id,
        ':trilha_id' => $trilha_id,
    ]);

    return $consulta->rowCount() > 0;
}

/**
 * Monta as opções de área do filtro a partir das trilhas disponíveis.
 *
 * @param array<int, array<string, mixed>> $trilhas
 * @return array<int, string>
 */
function areas_com_trilhas(array $trilhas): array
{
    $areas = [];

    foreach ($trilhas as $trilha) {
        $areas[(int) $trilha['area_id']] = (string) $trilha['area_nome'];
    }

    asort($areas);

    return $areas;
}

/**
 * Filtra o catálogo por texto, nível e área.
 *
 * @param array<int, array<string, mixed>> $trilhas
 * @return array<int, array<string, mixed>>
 */
function filtrar_trilhas(array $trilhas, string $busca, string $nivel, int $area_id): array
{
    $busca = trim($busca);

    return array_values(array_filter($trilhas, function (array $trilha) use ($busca, $nivel, $area_id): bool {
        if ($area_id > 0 && (int) $trilha['area_id'] !== $area_id) {
            return false;
        }

        if ($nivel !== '' && (string) $trilha['nivel_chave'] !== $nivel) {
            return false;
        }

        if ($busca !== '') {
            $texto = implode(' ', [
                (string) $trilha['nome'],
                (string) $trilha['descricao'],
                (string) $trilha['area_nome'],
                implode(' ', $trilha['tags']),
            ]);

            $encontrado = function_exists('mb_stripos')
                ? mb_stripos($texto, $busca, 0, 'UTF-8')
                : stripos($texto, $busca);

            if ($encontrado === false) {
                return false;
            }
        }

        return true;
    }));
}

/**
 * Conta os itens do catálogo para os números da página inicial.
 *
 * @return array{areas: int, trilhas: int, atividades: int}
 */
function resumo_catalogo(): array
{
    return [
        'areas' => (int) db()->query('SELECT COUNT(*) FROM areas')->fetchColumn(),
        'trilhas' => (int) db()->query('SELECT COUNT(*) FROM trilhas')->fetchColumn(),
        'atividades' => (int) db()->query('SELECT COUNT(*) FROM atividades')->fetchColumn(),
    ];
}

/**
 * Lista as trilhas para a gestão, com o nome da área pai.
 *
 * @return array<int, array<string, mixed>>
 */
function listar_trilhas_gestao(): array
{
    return db()->query(
        'SELECT t.id, t.area_id, t.nome, t.descricao, t.nivel, t.duracao, t.icone,
                t.tags, t.criado_em, a.nome AS area_nome
         FROM trilhas t
         INNER JOIN areas a ON a.id = t.area_id
         ORDER BY t.id'
    )->fetchAll();
}

/**
 * Busca uma trilha para a gestão, com contagens de atividades e progresso.
 *
 * @return array<string, mixed>|null
 */
function trilha_para_gestao(int $id): ?array
{
    $consulta = db()->prepare(
        'SELECT t.id, t.area_id, t.nome, t.descricao, t.nivel, t.duracao, t.icone,
                t.tags, t.criado_em, a.nome AS area_nome
         FROM trilhas t
         INNER JOIN areas a ON a.id = t.area_id
         WHERE t.id = :id
         LIMIT 1'
    );
    $consulta->execute([':id' => $id]);
    $trilha = $consulta->fetch();

    if ($trilha === false) {
        return null;
    }

    $consulta = db()->prepare('SELECT COUNT(*) FROM atividades WHERE trilha_id = :id');
    $consulta->execute([':id' => $id]);
    $trilha['atividades'] = (int) $consulta->fetchColumn();

    $consulta = db()->prepare('SELECT COUNT(*) FROM usuario_trilhas WHERE trilha_id = :id');
    $consulta->execute([':id' => $id]);
    $trilha['estudantes_iniciaram'] = (int) $consulta->fetchColumn();

    $consulta = db()->prepare(
        'SELECT COUNT(*)
         FROM atividades_concluidas c
         INNER JOIN atividades a ON a.id = c.atividade_id
         WHERE a.trilha_id = :id'
    );
    $consulta->execute([':id' => $id]);
    $trilha['conclusoes'] = (int) $consulta->fetchColumn();

    return $trilha;
}

/**
 * Conta atividades e registros de progresso vinculados a uma trilha.
 *
 * @return array{atividades: int, iniciadas: int, conclusoes: int}
 */
function trilha_quantidade_vinculos(int $id): array
{
    $consulta = db()->prepare('SELECT COUNT(*) FROM atividades WHERE trilha_id = :id');
    $consulta->execute([':id' => $id]);
    $atividades = (int) $consulta->fetchColumn();

    $consulta = db()->prepare('SELECT COUNT(*) FROM usuario_trilhas WHERE trilha_id = :id');
    $consulta->execute([':id' => $id]);
    $iniciadas = (int) $consulta->fetchColumn();

    $consulta = db()->prepare(
        'SELECT COUNT(*)
         FROM atividades_concluidas c
         INNER JOIN atividades a ON a.id = c.atividade_id
         WHERE a.trilha_id = :id'
    );
    $consulta->execute([':id' => $id]);
    $conclusoes = (int) $consulta->fetchColumn();

    return [
        'atividades' => $atividades,
        'iniciadas' => $iniciadas,
        'conclusoes' => $conclusoes,
    ];
}

/**
 * Lista as áreas disponíveis para o campo de seleção do formulário de trilha.
 *
 * @return array<int, string>
 */
function areas_opcoes(): array
{
    $opcoes = [];
    $consulta = db()->query('SELECT id, nome FROM areas ORDER BY id');

    foreach ($consulta->fetchAll() as $area) {
        $opcoes[(int) $area['id']] = (string) $area['nome'];
    }

    return $opcoes;
}

/**
 * Valida e grava uma trilha (criação quando id = 0; edição quando id > 0).
 *
 * @param array<string, mixed> $dados
 * @return array{sucesso: bool, erros: array<string, string>, valores: array<string, string>, id: int|null}
 */
function processar_trilha(array $dados): array
{
    $id_recebido = filter_var($dados['id'] ?? null, FILTER_VALIDATE_INT);
    $id = $id_recebido !== false && $id_recebido > 0 ? (int) $id_recebido : 0;

    $area_recebida = filter_var($dados['area_id'] ?? null, FILTER_VALIDATE_INT);
    $area_id = $area_recebida !== false && $area_recebida > 0 ? (int) $area_recebida : 0;

    $campos = ['nome', 'descricao', 'nivel', 'duracao', 'icone', 'tags'];
    $valores = ['id' => (string) $id, 'area_id' => (string) $area_id];

    foreach ($campos as $campo) {
        $valores[$campo] = valor_texto($dados, $campo);
    }

    $erros = [];
    $nivel = NivelTrilha::de_valor($valores['nivel']);
    $tamanho_nome = mb_strlen($valores['nome']);

    if ($area_id === 0) {
        $erros['area_id'] = 'Escolha a área pai da trilha.';
    } else {
        $consulta = db()->prepare('SELECT 1 FROM areas WHERE id = :id');
        $consulta->execute([':id' => $area_id]);

        if ($consulta->fetchColumn() === false) {
            $erros['area_id'] = 'A área escolhida não existe.';
        }
    }

    if ($tamanho_nome < 3 || $tamanho_nome > 120) {
        $erros['nome'] = 'O nome precisa ter entre 3 e 120 caracteres.';
    }

    $tamanho_descricao = mb_strlen($valores['descricao']);

    if ($tamanho_descricao < 10 || $tamanho_descricao > 5000) {
        $erros['descricao'] = 'A descrição precisa ter entre 10 e 5000 caracteres.';
    }

    if (!$nivel instanceof NivelTrilha) {
        $erros['nivel'] = 'Escolha um nível válido.';
    }

    if (mb_strlen($valores['duracao']) > 40) {
        $erros['duracao'] = 'A duração pode ter no máximo 40 caracteres.';
    }

    if (mb_strlen($valores['icone']) > 20) {
        $erros['icone'] = 'O ícone pode ter no máximo 20 caracteres.';
    }

    if (mb_strlen($valores['tags']) > 160) {
        $erros['tags'] = 'As tags podem ter no máximo 160 caracteres.';
    }

    if ($erros !== []) {
        return ['sucesso' => false, 'erros' => $erros, 'valores' => $valores, 'id' => null];
    }

    if ($id > 0 && trilha_para_gestao($id) === null) {
        return [
            'sucesso' => false,
            'erros' => ['geral' => 'Trilha não encontrada.'],
            'valores' => $valores,
            'id' => null,
        ];
    }

    $sql = $id > 0
        ? 'UPDATE trilhas
           SET area_id = :area_id, nome = :nome, descricao = :descricao,
               nivel = :nivel, duracao = :duracao, icone = :icone, tags = :tags
           WHERE id = :id'
        : 'INSERT INTO trilhas (area_id, nome, descricao, nivel, duracao, icone, tags)
           VALUES (:area_id, :nome, :descricao, :nivel, :duracao, :icone, :tags)';

    try {
        $consulta = db()->prepare($sql);
        $parametros = [];

        foreach (array_merge(['area_id'], $campos) as $campo) {
            $parametros[':' . $campo] = $valores[$campo];
        }

        if ($id > 0) {
            $parametros[':id'] = $id;
        }

        $consulta->execute($parametros);

        return [
            'sucesso' => true,
            'erros' => [],
            'valores' => $valores,
            'id' => $id > 0 ? $id : (int) db()->lastInsertId(),
        ];
    } catch (PDOException $erro) {
        error_log('TechPath: falha ao salvar trilha: ' . $erro->getMessage());

        return [
            'sucesso' => false,
            'erros' => ['geral' => 'Não foi possível salvar a trilha agora. Tente novamente.'],
            'valores' => $valores,
            'id' => null,
        ];
    }
}

/**
 * Exclui uma trilha pelo identificador; atividades e progresso são removidos por CASCADE.
 */
function excluir_trilha(int $id): bool
{
    $consulta = db()->prepare('DELETE FROM trilhas WHERE id = :id');
    $consulta->execute([':id' => $id]);

    return $consulta->rowCount() > 0;
}
