# 🗄️ Esquema de Dados e Banco de Dados - PoupApp

## 1. Conexão, Auto-Migração e Compatibilidade Legada
A conexão é centralizada em `conexao.php`. O script executa:
1. Auto-criação do banco `poupapp` e criação individual de cada tabela (`usuarios`, `metas`, `aportes`, `historico_quiz`, `produtos_negocio`) com fallback resiliente caso tabelas legadas não suportem chaves estrangeiras.
2. **Migração automática de colunas legadas (`ALTER TABLE`):** Caso o banco local já possua tabelas criadas em versões anteriores (ex: `usuarios` sem a coluna `xp` ou `criado_em`), o sistema inspeciona via `SHOW COLUMNS` e adiciona automaticamente as colunas ausentes sem perda de dados.
3. **Auto-seeding de contas de demonstração:** Garante que os perfis acadêmicos de demonstração (`mariana.souza@escola.edu.br` e `lucas.silva@escola.edu.br`, senha `123456`) estejam disponíveis automaticamente para testes em `login.php`.

---

## 2. Diagrama Entidade-Relacionamento (Conceitual)

```text
+-------------------+       1:N       +-------------------+
|     usuarios      | <-------------- |       metas       |
+-------------------+                 +-------------------+
| id (PK)           |                 | id (PK)           |
| nome              |                 | usuario_id (FK)   |
| email (UNIQUE)    |                 | nome              |
| senha             |                 | valor_total       |
| xp                |                 | valor_guardado    |
| criado_em         |                 | aporte_mensal     |
+-------------------+                 | criado_em         |
          |                           +-------------------+
          | 1:N
          v
+-----------------------+
|    historico_quiz     |
+-----------------------+
| id (PK)               |
| usuario_id (FK)       |
| quiz_id               |
| xp_ganho              |
| acertos               |
| total_perguntas       |
| data_conclusao        |
+-----------------------+
```

---

## 3. DDL das Tabelas

```sql
CREATE DATABASE IF NOT EXISTS `poupapp` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `poupapp`;

-- Tabela de Usuários / Alunos
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    xp INT DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela de Metas Financeiras
CREATE TABLE IF NOT EXISTS metas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    nome VARCHAR(100) NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    valor_guardado DECIMAL(10,2) DEFAULT 0.00,
    aporte_mensal DECIMAL(10,2) DEFAULT 0.00,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabela de Histórico de Aportes Financeiros
CREATE TABLE IF NOT EXISTS aportes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meta_id INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (meta_id) REFERENCES metas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabela de Histórico de Quizzes Realizados
CREATE TABLE IF NOT EXISTS historico_quiz (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    quiz_id INT NOT NULL,
    xp_ganho INT NOT NULL,
    acertos INT NOT NULL,
    total_perguntas INT NOT NULL,
    data_conclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;
```
