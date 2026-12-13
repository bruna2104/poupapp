# 💡 PoupApp — Plataforma de Educação Financeira para o Ensino Médio

> Plataforma web interativa e gamificada de educação financeira e microempreendedorismo jovem, desenvolvida como projeto acadêmico universitário em conformidade com a Base Nacional Comum Curricular (BNCC).

---

## 🎓 Identificação Acadêmica

| Campo | Informação |
| :--- | :--- |
| **Instituição** | FAISP - Faculdade Interativa de São Paulo |
| **Disciplina** | Prática de Pesquisa III |
| **Professor Responsável** | Fernando Silva |
| **Alinhamento Pedagógico** | BNCC — Temas Contemporâneos Transversais (Educação Financeira) e Itinerários Formativos (Empreendedorismo Jovem) |

---

## 📌 Visão Geral

O **PoupApp** transforma o aprendizado de finanças pessoais no Ensino Médio em uma experiência prática e gamificada. O estudante planeja metas de economia, simula juros compostos e orçamento mensal, aprende em pílulas de conhecimento, testa seus conhecimentos em quizzes com pontuação em XP, acompanha o ranking da turma e calcula margens de lucro para seus primeiros projetos empreendedores — culminando em um certificado/relatório imprimível para avaliação docente.

---

## 🧩 Módulos Implementados

| Módulo | Arquivo(s) | Descrição |
| :--- | :--- | :--- |
| **Página Inicial (Home)** | `index.php` | Dashboard minimalista com resumo de XP, metas ativas, progresso e acesso rápido aos módulos. |
| **Minhas Metas** | `metas.php` | Criação de objetivos financeiros, registro de aportes, barras de progresso, extrato e badges. |
| **Simulador do Futuro** | `simulador.php` | Simulação de juros compostos (efeito do lanche) e divisão orçamentária pela regra 50-30-20. |
| **Quizzes Gamificados** | `quizzes.php` + `jogar_quiz.php` | Trilhas de perguntas com feedback didático imediato, pontuação e acúmulo de XP no perfil. |
| **Dicas Financeiras** | `dicas.php` + `ver_dica.php` | Pílulas de microlearning com filtros por tema e desafios práticos para o cotidiano escolar. |
| **Vitrine Empreendedora** | `negocios.php` | Mural escolar de iniciativas empreendedoras com calculadora de lucro, margem e reinvestimento. |
| **Ranking da Turma** | `ranking.php` | Classificação gamificada de estudantes por XP com pódio, níveis de evolução e filtros. |
| **Relatório & Certificado** | `relatorio.php` | Relatório consolidado de desempenho e certificado escolar pronto para impressão/PDF. |
| **Documentação BNCC** | `sobre.php` | Apresentação institucional do projeto e detalhamento das competências da BNCC contempladas. |
| **Autenticação & Cadastro** | `login.php` + `cadastro.php` | Registro e acesso de estudantes com controle de sessão PHP (`logout.php` para encerramento). |

---

## 🛠️ Arquitetura & Stack Técnica

- **Back-end:** PHP 8+ com acesso a dados via **PDO** (`conexao.php`).
- **Banco de Dados:** MySQL / MariaDB (`poupapp`, charset `utf8mb4`) com **5 tabelas** (`usuarios`, `metas`, `aportes`, `historico_quiz`, `produtos_negocio`), auto-criação e auto-migração automática na primeira conexão, além de script standalone em `database/poupapp.sql`.
- **Front-end:** HTML5 semântico, **CSS3 Responsivo** (`style.css`) e **JavaScript Vanilla** (sem dependências externas de build ou frameworks pesados).
- **Segurança:**
  - Senhas protegidas com hash **BCRYPT** (`password_hash` / `password_verify`).
  - Consultas parametrizadas com **Prepared Statements** via PDO contra SQL Injection.
  - Sanitização de saídas HTML (`htmlspecialchars`) contra **XSS**.

---

## 🚀 Como Executar Localmente no XAMPP

1. **Copiar o projeto:** Clone ou extraia este repositório dentro da pasta `htdocs` do XAMPP:
   ```text
   C:\xampp\htdocs\trabalho-fernando
   ```
2. **Iniciar os serviços:** Abra o **XAMPP Control Panel** e inicie os módulos **Apache** e **MySQL**.
3. **Acessar no navegador:**
   ```text
   http://localhost/trabalho-fernando/
   ```
4. **Configuração do Banco de Dados (Automática ou Manual):**
   - **Auto-migração (Automática):** Ao acessar o sistema pela primeira vez, `conexao.php` cria automaticamente o banco `poupapp` e todas as 5 tabelas necessárias no MySQL local (`root` sem senha).
   - **Importação Manual com Dados de Exemplo (Recomendado para avaliação):** Para popular imediatamente o banco com perfis de estudantes, metas, aportes e histórico de quizzes, importe o arquivo `database/poupapp.sql` pelo **phpMyAdmin** (`http://localhost/phpmyadmin`) ou via terminal:
     ```bash
     mysql -u root < database/poupapp.sql
     ```

---

## 🔑 Credenciais de Demonstração

Após importar `database/poupapp.sql`, utilize qualquer uma das contas estudantis abaixo para avaliação imediata:

| Estudante | E-mail | Senha |
| :--- | :--- | :--- |
| **Mariana Souza** | `mariana.souza@escola.edu.br` | `123456` |
| **Lucas Silva** | `lucas.silva@escola.edu.br` | `123456` |

---

## ✅ Garantia de Qualidade (QA)

O projeto conta com especificações técnicas completas documentadas na pasta [`specs/`](specs/README.md) (arquitetura, modelagem de banco e especificações funcionais de cada módulo) e uma suíte de testes automatizados em CLI nativo.

Para executar todas as **64 verificações automatizadas** (linter de sintaxe PHP, cálculo de níveis XP, matemática financeira de juros compostos/regra 50-30-20, criptografia BCRYPT e regras de microempreendedorismo):

```bash
php tests/test_runner.php
```

Resultado esperado: **64/64 verificações aprovadas (100% de conformidade)**.
