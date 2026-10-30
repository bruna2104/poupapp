# 🏛️ Arquitetura e Stack Tecnológica - PoupApp

## 1. Visão Geral da Arquitetura
O PoupApp é uma aplicação web monolítica orientada a páginas leves e interativas, estruturada para execução local no ambiente **XAMPP (Apache + PHP + MariaDB/MySQL)**.

A arquitetura adota o padrão de separação de responsabilidades modular com renderização server-side (SSR) em PHP e aprimoramento progressivo no front-end com JavaScript Vanilla.

---

## 2. Tecnologias Utilizadas

| Camada | Tecnologia | Justificativa Técnica |
| :--- | :--- | :--- |
| **Linguagem Backend** | PHP 8.2+ | Compatibilidade universal com servidores acadêmicos e XAMPP; simplicidade e rapidez. |
| **Banco de Dados** | MySQL 8.0+ / MariaDB | Modelo relacional confiável com integridade referencial (`FOREIGN KEY`). |
| **Acesso a Dados** | PHP PDO (PHP Data Objects) | Suporte a Prepared Statements (mitigação de SQL Injection) e tratamento robusto de exceções. |
| **Segurança / Criptografia** | `password_hash(PASSWORD_DEFAULT)` | Algoritmo BCRYPT padrão da indústria para senhas de alunos. |
| **Front-end / Estilo** | CSS3 Moderno (Custom Properties) | Variáveis de cores, Flexbox e CSS Grid responsivos sem dependência de frameworks externos pesados. |
| **Front-end / Interatividade** | JavaScript Vanilla (ES6+) | Manipulação dinâmica de DOM, fetch assíncrono para XP e cálculos matemáticos no client-side. |

---

## 3. Padrões e Convenções

### 3.1 Padrão de Nomenclatura
- **Arquivos PHP:** `snake_case.php` (ex: `jogar_quiz.php`, `ver_dica.php`).
- **Tabelas do Banco:** Plural em minúsculo (ex: `usuarios`, `metas`, `historico_quiz`).
- **Colunas do Banco:** `snake_case` (ex: `valor_total`, `usuario_id`, `data_conclusao`).
- **Variáveis e Funções PHP:** `snake_case` (ex: `$usuario_atual`, `calcular_nivel()`).
- **Classes CSS:** `kebab-case` (ex: `meta-card`, `btn-primary`, `user-pill`).

### 3.2 Segurança e Resiliência
1. **Sanitização:** Todos os dados exibidos no HTML devem ser escapados com `htmlspecialchars($var, ENT_QUOTES, 'UTF-8')`.
2. **Consultas SQL:** Jamais concatenar variáveis diretamente em strings SQL; sempre utilizar `$stmt->prepare()` com placeholders `?` ou nomeados.
3. **Modo Resiliente (Fallback):** Toda página deve continuar operacional mesmo se a conexão MySQL falhar, utilizando contingência via `$_SESSION`.
