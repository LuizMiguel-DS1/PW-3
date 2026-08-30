-- =========================================================
-- CRUD Mundo - Banco de Dados
-- =========================================================

CREATE DATABASE IF NOT EXISTS bd_mundo;
USE bd_mundo;

-- =========================================================
-- Tabelas principais do CRUD
-- =========================================================

CREATE TABLE IF NOT EXISTS continentes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(80),
    populacao VARCHAR(50),
    area VARCHAR(50),
    total_paises VARCHAR(20)
);

CREATE TABLE IF NOT EXISTS governantes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100),
    partido VARCHAR(100),
    nascimento DATE NULL,
    idade VARCHAR(10),
    inicio_mandato DATE NULL,
    fim_mandato DATE NULL
);

CREATE TABLE IF NOT EXISTS paises (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100),
    continente_id INT,
    governante_id INT,
    populacao VARCHAR(50),
    area VARCHAR(50),
    idioma VARCHAR(80),
    clima VARCHAR(80),
    regime VARCHAR(80),
    moeda VARCHAR(80)
);

CREATE TABLE IF NOT EXISTS cidades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100),
    pais_id INT,
    populacao VARCHAR(50),
    area VARCHAR(50),
    clima VARCHAR(80),
    fundacao DATE NULL
);

-- =========================================================
-- Autenticação do Usuário
-- =========================================================

CREATE TABLE IF NOT EXISTS usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tentativas INT NOT NULL DEFAULT 0,
    bloqueado TINYINT(1) NOT NULL DEFAULT 0,
    primeiro_acesso TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NULL,
    usuario_nome VARCHAR(50),
    acao VARCHAR(150) NOT NULL,
    data_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- =========================================================
-- Usuário administrador padrão
-- usuario: admin | senha: admin123
-- (o sistema obriga a troca dessa senha no primeiro login)
-- =========================================================

INSERT INTO usuarios (nome, usuario, senha, primeiro_acesso)
VALUES (
    'Administrador',
    'admin',
    '$2b$10$AQtgpI3WRQXfW2RM2oMreOPrbfqFtgsTNhCCg3BpfvgIlEBf3gMgS',
    1
);
