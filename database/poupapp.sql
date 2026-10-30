-- ==============================================================================
-- PROJETO ACADÊMICO: POUPAPP - EDUCAÇÃO FINANCEIRA PARA O ENSINO MÉDIO
-- ==============================================================================
-- Descrição:
-- Script SQL standalone para criação da estrutura do banco de dados e inserção
-- de dados iniciais (Seed Data) com perfis acadêmicos de estudantes, metas
-- financeiras, histórico de aportes e registro de quizzes gamificados.
--
-- INSTRUÇÕES DE IMPORTAÇÃO:
-- 1. Via phpMyAdmin (XAMPP):
--    a) Abra o painel do XAMPP e inicie o módulo MySQL e Apache.
--    b) Acesse no navegador: http://localhost/phpmyadmin
--    c) Clique na aba superior "Importar".
--    d) Selecione este arquivo (database/poupapp.sql).
--    e) Role até o final e clique no botão "Executar" (ou "Importar").
--
-- 2. Via Linha de Comando (Terminal / CMD / PowerShell no XAMPP):
--    mysql -u root -p < database/poupapp.sql
--    (ou apenas "mysql -u root < database/poupapp.sql" se não houver senha no root)
--
-- Credenciais de teste geradas:
-- Todos os estudantes de exemplo possuem a senha padrão: 123456
-- ==============================================================================

-- 1. Criação do Banco de Dados
CREATE DATABASE IF NOT EXISTS `poupapp`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `poupapp`;

-- Desativa temporariamente a checagem de chaves estrangeiras para limpeza/recriação
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `aportes`;
DROP TABLE IF EXISTS `historico_quiz`;
DROP TABLE IF EXISTS `metas`;
DROP TABLE IF EXISTS `usuarios`;

SET FOREIGN_KEY_CHECKS = 1;

-- ==============================================================================
-- 2. DDL - Definição das Tabelas
-- ==============================================================================

-- Tabela de Usuários / Estudantes
CREATE TABLE `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nome` VARCHAR(100) NOT NULL COMMENT 'Nome completo do estudante',
    `email` VARCHAR(150) NOT NULL UNIQUE COMMENT 'E-mail acadêmico ou pessoal do estudante',
    `senha` VARCHAR(255) NOT NULL COMMENT 'Hash seguro da senha (bcrypt/PASSWORD_DEFAULT)',
    `xp` INT DEFAULT 0 COMMENT 'Pontuação acumulada de experiência gamificada',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data e hora do cadastro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Metas Financeiras
CREATE TABLE `metas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NOT NULL COMMENT 'ID do estudante proprietário da meta',
    `nome` VARCHAR(100) NOT NULL COMMENT 'Título ou objetivo da meta (ex: Viagem de Formatura)',
    `valor_total` DECIMAL(10,2) NOT NULL COMMENT 'Valor total estipulado para a meta',
    `valor_guardado` DECIMAL(10,2) DEFAULT 0.00 COMMENT 'Valor total já poupado até o momento',
    `aporte_mensal` DECIMAL(10,2) DEFAULT 0.00 COMMENT 'Compromisso mensal planejado de economia',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data e hora de criação da meta',
    CONSTRAINT `fk_metas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Histórico de Aportes Financeiros
CREATE TABLE `aportes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `meta_id` INT NOT NULL COMMENT 'ID da meta a que o aporte pertence',
    `valor` DECIMAL(10,2) NOT NULL COMMENT 'Valor financeiro depositado na meta',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data e hora do aporte',
    CONSTRAINT `fk_aportes_meta` FOREIGN KEY (`meta_id`) REFERENCES `metas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Histórico de Quizzes Gamificados
CREATE TABLE `historico_quiz` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NULL COMMENT 'ID do estudante que realizou o quiz',
    `quiz_id` INT NOT NULL COMMENT 'Identificador do quiz no sistema',
    `xp_ganho` INT NOT NULL COMMENT 'Quantidade de pontos XP conquistados na tentativa',
    `acertos` INT NOT NULL COMMENT 'Número de questões respondidas corretamente',
    `total_perguntas` INT NOT NULL COMMENT 'Número total de questões do quiz',
    `data_conclusao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data e hora da realização do quiz',
    CONSTRAINT `fk_historico_quiz_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==============================================================================
-- 3. SEED DATA - Dados Iniciais Acadêmicos
-- ==============================================================================

-- Senha padrão para todos os estudantes de teste: '123456'
-- Hash Bcrypt gerado: $2y$10$39D5ZQAFP6JBUbHcGJNHWe79I/1deShta4vneGLbdiIUunpbAX9z6
INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `xp`, `criado_em`) VALUES
(1, 'Lucas Silva', 'lucas.silva@escola.edu.br', '$2y$10$39D5ZQAFP6JBUbHcGJNHWe79I/1deShta4vneGLbdiIUunpbAX9z6', 120, '2026-08-01 08:30:00'),
(2, 'Mariana Souza', 'mariana.souza@escola.edu.br', '$2y$10$39D5ZQAFP6JBUbHcGJNHWe79I/1deShta4vneGLbdiIUunpbAX9z6', 250, '2026-08-05 10:15:00'),
(3, 'Gabriel Santos', 'gabriel.santos@escola.edu.br', '$2y$10$39D5ZQAFP6JBUbHcGJNHWe79I/1deShta4vneGLbdiIUunpbAX9z6', 80, '2026-08-10 14:00:00'),
(4, 'Beatriz Lima', 'beatriz.lima@escola.edu.br', '$2y$10$39D5ZQAFP6JBUbHcGJNHWe79I/1deShta4vneGLbdiIUunpbAX9z6', 310, '2026-08-12 09:45:00');

-- Metas de Estudantes do Ensino Médio
INSERT INTO `metas` (`id`, `usuario_id`, `nome`, `valor_total`, `valor_guardado`, `aporte_mensal`, `criado_em`) VALUES
(1, 1, 'Viagem de Formatura do 3º Ano', 1200.00, 450.00, 100.00, '2026-08-15 11:00:00'),
(2, 2, 'Curso Preparatório para o ENEM', 800.00, 800.00, 150.00, '2026-08-16 15:30:00'),
(3, 3, 'Novo Celular para Aulas e Estudos', 1500.00, 300.00, 100.00, '2026-08-20 16:00:00'),
(4, 4, 'Notebook para a Faculdade', 3000.00, 1200.00, 250.00, '2026-08-22 13:20:00');

-- Aportes Registrados nas Metas
INSERT INTO `aportes` (`id`, `meta_id`, `valor`, `criado_em`) VALUES
(1, 1, 150.00, '2026-09-01 10:00:00'),
(2, 1, 300.00, '2026-10-01 14:30:00'),
(3, 2, 400.00, '2026-08-25 09:15:00'),
(4, 2, 400.00, '2026-09-25 11:00:00'),
(5, 3, 300.00, '2026-09-10 16:45:00'),
(6, 4, 600.00, '2026-09-05 08:20:00'),
(7, 4, 600.00, '2026-10-05 17:10:00');

-- Histórico de Quizzes Realizados pelos Estudantes
INSERT INTO `historico_quiz` (`id`, `usuario_id`, `quiz_id`, `xp_ganho`, `acertos`, `total_perguntas`, `data_conclusao`) VALUES
(1, 1, 1, 50, 5, 5, '2026-08-20 10:30:00'),
(2, 2, 1, 50, 5, 5, '2026-08-21 14:10:00'),
(3, 2, 2, 50, 5, 5, '2026-09-02 16:00:00'),
(4, 3, 1, 30, 3, 5, '2026-08-25 11:45:00'),
(5, 4, 1, 50, 5, 5, '2026-08-22 09:15:00'),
(6, 4, 2, 50, 5, 5, '2026-09-05 15:20:00'),
(7, 4, 3, 50, 5, 5, '2026-09-18 17:00:00');
