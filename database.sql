-- =========================================================
-- DumbFit Academia - Banco de Dados
-- Projeto A3 - Sistemas de Desenvolvimento
-- Grupo: Lucas Amaral, Joao Victor, Lucas Vieira
-- =========================================================

CREATE DATABASE IF NOT EXISTS academia
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE academia;

-- ---------------------------------------------------------
-- MODALIDADES
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS modalidades (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nome          VARCHAR(100) NOT NULL,
  descricao     TEXT,
  capacidade_max INT DEFAULT 20,
  ativo         TINYINT(1) DEFAULT 1,
  criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- PLANOS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS planos (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nome          VARCHAR(100) NOT NULL,
  descricao     TEXT,
  valor         DECIMAL(10,2) NOT NULL,
  duracao_dias  INT NOT NULL,
  ativo         TINYINT(1) DEFAULT 1,
  criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- INSTRUTORES
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS instrutores (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  nome             VARCHAR(100) NOT NULL,
  cpf              VARCHAR(14) UNIQUE NOT NULL,
  email            VARCHAR(100),
  telefone         VARCHAR(20),
  especialidade    VARCHAR(100),
  data_contratacao DATE,
  ativo            TINYINT(1) DEFAULT 1,
  criado_em        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- ALUNOS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS alunos (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  nome            VARCHAR(100) NOT NULL,
  cpf             VARCHAR(14) UNIQUE NOT NULL,
  email           VARCHAR(100),
  telefone        VARCHAR(20),
  data_nascimento DATE,
  ativo           TINYINT(1) DEFAULT 1,
  criado_em       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- MATRICULAS
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS matriculas (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  aluno_id      INT NOT NULL,
  plano_id      INT NOT NULL,
  modalidade_id INT,
  instrutor_id  INT,
  data_inicio   DATE NOT NULL,
  data_fim      DATE NOT NULL,
  status        ENUM('ativa','vencida','cancelada') DEFAULT 'ativa',
  valor_pago    DECIMAL(10,2),
  observacoes   TEXT,
  criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (aluno_id)      REFERENCES alunos(id)      ON DELETE RESTRICT,
  FOREIGN KEY (plano_id)      REFERENCES planos(id)      ON DELETE RESTRICT,
  FOREIGN KEY (modalidade_id) REFERENCES modalidades(id) ON DELETE SET NULL,
  FOREIGN KEY (instrutor_id)  REFERENCES instrutores(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =========================================================
-- DADOS DE EXEMPLO
-- =========================================================

INSERT INTO modalidades (nome, descricao, capacidade_max) VALUES
('Musculacao',   'Treino com pesos e maquinas', 50),
('Spinning',     'Aula de ciclismo indoor de alta intensidade', 20),
('Yoga',         'Pratica de yoga e meditacao para equilibrio corpo-mente', 15),
('Crossfit',     'Treino funcional de alta intensidade', 25),
('Natacao',      'Aulas de natacao para todos os niveis', 30);

INSERT INTO planos (nome, descricao, valor, duracao_dias) VALUES
('Mensal',      'Acesso completo por 30 dias', 89.90, 30),
('Trimestral',  'Acesso completo por 90 dias com desconto', 239.90, 90),
('Semestral',   'Acesso completo por 180 dias com desconto especial', 429.90, 180),
('Anual',       'Acesso completo por 365 dias, melhor custo-beneficio', 799.90, 365);

INSERT INTO instrutores (nome, cpf, email, telefone, especialidade, data_contratacao) VALUES
('Carlos Ferreira',  '111.222.333-44', 'carlos@dumbfit.com',  '(11) 98765-4321', 'Musculacao e Hipertrofia', '2022-01-10'),
('Ana Oliveira',     '222.333.444-55', 'ana@dumbfit.com',     '(11) 97654-3210', 'Yoga e Pilates',           '2022-03-15'),
('Rafael Mendes',    '333.444.555-66', 'rafael@dumbfit.com',  '(11) 96543-2109', 'Crossfit e Funcional',     '2023-02-01'),
('Juliana Costa',    '444.555.666-77', 'juliana@dumbfit.com', '(11) 95432-1098', 'Spinning e Cardio',        '2021-11-20');

INSERT INTO alunos (nome, cpf, email, telefone, data_nascimento) VALUES
('Lucas Amaral Evangelista', '123.456.789-01', 'lucas@email.com',    '(11) 91234-5678', '2002-05-15'),
('Joao Victor de Sousa',     '234.567.890-12', 'joao@email.com',     '(11) 92345-6789', '2001-08-22'),
('Maria Silva Santos',       '345.678.901-23', 'maria@email.com',    '(11) 93456-7890', '1995-03-10'),
('Pedro Henrique Santos',    '456.789.012-34', 'pedro@email.com',    '(11) 94567-8901', '1988-12-05'),
('Fernanda Lima Carvalho',   '567.890.123-45', 'fernanda@email.com', '(11) 95678-9012', '1993-07-18'),
('Gustavo Rocha Pereira',    '678.901.234-56', 'gustavo@email.com',  '(11) 96789-0123', '2000-11-30'),
('Patricia Alves Moreira',   '789.012.345-67', 'patricia@email.com', '(11) 97890-1234', '1990-04-25'),
('Roberto Nunes Oliveira',   '890.123.456-78', 'roberto@email.com',  '(11) 98901-2345', '1985-09-14'),
('Amanda Castro Ribeiro',    '901.234.567-89', 'amanda@email.com',   '(11) 99012-3456', '1998-06-08'),
('Thiago Vieira Gomes',      '012.345.678-90', 'thiago@email.com',   '(11) 90123-4567', '2003-02-19');

INSERT INTO matriculas (aluno_id, plano_id, modalidade_id, instrutor_id, data_inicio, data_fim, status, valor_pago) VALUES
(1,  2, 1, 1, '2025-01-01', '2025-03-31', 'ativa',     239.90),
(2,  1, 1, 1, '2025-05-01', '2025-05-31', 'ativa',      89.90),
(3,  3, 2, 4, '2025-01-01', '2025-06-30', 'ativa',     429.90),
(4,  4, 1, 1, '2025-01-01', '2025-12-31', 'ativa',     799.90),
(5,  1, 3, 2, '2025-05-01', '2025-05-31', 'ativa',      89.90),
(6,  2, 4, 3, '2025-03-01', '2025-05-31', 'ativa',     239.90),
(7,  1, 5, NULL, '2025-04-15', '2025-05-15', 'vencida',  89.90),
(8,  3, 1, 1, '2024-12-01', '2025-05-31', 'ativa',     429.90),
(9,  2, 2, 4, '2025-02-15', '2025-05-15', 'vencida',   239.90),
(10, 4, 4, 3, '2025-01-01', '2025-12-31', 'ativa',     799.90);
