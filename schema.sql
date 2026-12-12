-- TechPath — estrutura do banco de dados
-- Execute com: mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS controle
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE controle;

-- Contas de acesso ao sistema (F1)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuarios_email (email)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Áreas de tecnologia (F2)
CREATE TABLE IF NOT EXISTS areas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    resumo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    icone VARCHAR(20) NOT NULL DEFAULT '',
    badge VARCHAR(40) NOT NULL DEFAULT '',
    classe_badge VARCHAR(40) NOT NULL DEFAULT '',
    aprendizados TEXT NOT NULL,
    topicos VARCHAR(160) NOT NULL DEFAULT '',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_areas_nome (nome)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Trilhas de aprendizagem (F3)
CREATE TABLE IF NOT EXISTS trilhas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    area_id INT UNSIGNED NOT NULL,
    nome VARCHAR(120) NOT NULL,
    descricao TEXT NOT NULL,
    nivel ENUM('iniciante', 'intermediario', 'avancado') NOT NULL DEFAULT 'iniciante',
    duracao VARCHAR(40) NOT NULL DEFAULT '',
    icone VARCHAR(20) NOT NULL DEFAULT '',
    tags VARCHAR(160) NOT NULL DEFAULT '',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_trilhas_area (area_id),
    CONSTRAINT fk_trilhas_area
        FOREIGN KEY (area_id) REFERENCES areas (id)
        ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Atividades de cada trilha, na ordem de aprendizagem (F4)
CREATE TABLE IF NOT EXISTS atividades (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    trilha_id INT UNSIGNED NOT NULL,
    posicao INT UNSIGNED NOT NULL,
    titulo VARCHAR(160) NOT NULL,
    descricao TEXT NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_atividades_trilha_posicao (trilha_id, posicao),
    CONSTRAINT chk_atividades_posicao CHECK (posicao > 0),
    CONSTRAINT fk_atividades_trilha
        FOREIGN KEY (trilha_id) REFERENCES trilhas (id)
        ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Trilhas iniciadas por cada estudante (F3)
CREATE TABLE IF NOT EXISTS usuario_trilhas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    trilha_id INT UNSIGNED NOT NULL,
    iniciada_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuario_trilhas (usuario_id, trilha_id),
    CONSTRAINT fk_usuario_trilhas_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_usuario_trilhas_trilha
        FOREIGN KEY (trilha_id) REFERENCES trilhas (id)
        ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Atividades concluídas por cada estudante (F4)
CREATE TABLE IF NOT EXISTS atividades_concluidas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    atividade_id INT UNSIGNED NOT NULL,
    concluida_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_atividades_concluidas (usuario_id, atividade_id),
    CONSTRAINT fk_atividades_concluidas_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_atividades_concluidas_atividade
        FOREIGN KEY (atividade_id) REFERENCES atividades (id)
        ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
