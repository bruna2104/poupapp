# 🎓 Especificação: Sobre o Projeto e Alinhamento BNCC (Redesign Minimalista)

## 1. Objetivo
Redesenhar `sobre.php` com estética executiva minimalista "Jovem Adulto" (paleta `#0f172a` / `#1e293b`, estilo Notion/Case Acadêmico), eliminando caixas coloridas antigas, atualizando o escopo real de todo o ecossistema PoupApp e incorporando os dados oficiais de identificação universitária para avaliação docente.

## 2. Requisitos Funcionais e de UX

### RF-01 (Cabeçalho Executivo em `#0f172a` + Métricas do Ecossistema)
- Painel superior limpo em azul ardósia escuro (`#0f172a` / `#1e293b`):
  - Etiqueta discreta: *"FAISP • Prática de Pesquisa III"*.
  - Título e resumo conciso sobre o propósito do PoupApp (educação financeira na transição do Ensino Médio para a vida adulta).
  - Rodapé interno com 4 métricas discretas em linha: `7 Módulos`, `5 Tabelas SQL`, `64 Testes CLI` e `100% BNCC`.

### RF-02 (Alinhamento Pedagógico à BNCC em Grid 2×2)
- Eliminar a caixa verde antiga e apresentar 4 cards brancos limpos e uniformes:
  1. 🎯 **Planejamento & Autonomia:** Orçamento pessoal, metas com prazos e Regra 50-30-20.
  2. 🛒 **Consumo Consciente:** Distinção entre necessidade e desejo, combate ao impulso.
  3. 📈 **Matemática Financeira Aplicada:** Juros compostos, inflação, Taxa Selic e crédito consciente.
  4. 💼 **Empreendedorismo Jovem (Itinerários Formativos):** Vitrine escolar, precificação e regra 50/50 de capital de giro e reinvestimento.

### RF-03 (Pilares Metodológicos & Mapa Navegável da Plataforma)
- Grid clean de 2 colunas apresentando os 4 pilares conectados diretamente aos módulos da plataforma:
  - Gamificação Ativa (`ranking.php` / `quizzes.php`)
  - Microlearning Editorial (`dicas.php`)
  - Simulação Prática (`simulador.php` / `metas.php`)
  - Laboratório Empreendedor (`negocios.php`)

### RF-04 (Arquitetura, QA & Ficha de Identificação Acadêmica Clean)
- Substituir a antiga caixa amarela tracejada por uma **tabela minimalista em fundo neutro (`#f8fafc`)** com dados oficiais:
  - **Instituição:** FAISP - Faculdade Interativa de São Paulo
  - **Disciplina:** Prática de Pesquisa III
  - **Professor Responsável:** Fernando Silva
  - **Projeto:** PoupApp — Plataforma Web de Educação Financeira
  - **Público-Alvo:** Estudantes do Ensino Médio (1º, 2º e 3º anos)
  - **Arquitetura & Banco:** PHP 8 (PDO) + MySQL/MariaDB (5 tabelas com auto-migração e `database/poupapp.sql`) + CSS3 Responsivo + JS Vanilla
  - **Segurança:** Criptografia `password_hash(BCRYPT)`, PDO Prepared Statements contra SQL Injection e sanitização XSS (`htmlspecialchars`)
  - **Garantia de Qualidade (QA):** Suíte automatizada CLI (`php tests/test_runner.php`) com 64 verificações (sintaxe, gamificação, matemática financeira, segurança e empreendedorismo)
- Atalho limpo no rodapé para **`Ver Relatório / Certificado Acadêmico →`** (`relatorio.php`).

### RF-05 (Qualidade e Vocabulário)
- Vocabulário formal jovem-adulto (sem gírias informais) e 100% de aprovação em `php tests/test_runner.php`.

## 3. Arquivos de Referência
- `sobre.php`
- `specs/README.md`
- `tests/test_runner.php`
