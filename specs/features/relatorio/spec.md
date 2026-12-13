# 📄 Especificação: Relatório / Certificado de Desempenho Escolar (Redesign Minimalista A4)

## 1. Objetivo
Redesenhar `relatorio.php` como um documento universitário oficial, limpo e minimalista na paleta `#0f172a` / `#1e293b`, pronto para visualização em tela e exportação/impressão elegante em folha A4 (`@media print`) com a identificação institucional da FAISP e do professor responsável.

## 2. Requisitos Funcionais e de UX

### RF-01 (Barra Superior Limpa — Somente Tela)
- Barra minimalista (oculta em `@media print`) com link `← Voltar ao Painel` e botão principal `#0f172a` **`🖨️ Imprimir / Salvar PDF`** (`window.print()`).
- Se não logado (modo demonstração), exibir aviso discreto e limpo convidando a fazer login ou criar conta.

### RF-02 (Cabeçalho Institucional Oficial em `#0f172a`)
- Filete superior refinado em `#0f172a` e cabeçalho do certificado sem cores do tema antigo (`#1e3c72`):
  - **Instituição:** `FAISP - Faculdade Interativa de São Paulo`
  - **Disciplina:** `Prática de Pesquisa III`
  - **Título:** `Relatório de Desempenho & Certificado`
  - **Programa:** `PoupApp • Educação Financeira para o Ensino Médio`
  - Selo discreto à direita com: Habilidades BNCC (`EM13MAT303 • EM13CHS102`), Data/Hora de Emissão e Código de Autenticidade.

### RF-03 (Identificação do Estudante & 4 KPIs Uniformes)
- Bloco limpo de identificação do estudante (Nome, Matrícula, E-mail, Data de Início e Situação).
- 4 KPIs em **cards brancos uniformes com borda sutil `#e2e8f0`** (eliminando os degradês amarelo/azul/verde chamativos) com `tabular-nums`:
  1. Nível de Domínio
  2. Pontuação Total (XP)
  3. Total Economizado em Metas (R$)
  4. Desempenho Geral (Quizzes / Metas cumpridas)

### RF-04 (Tabelas Enxutas & Medalhas em Chips Horizontais)
- Tabela limpa de **Quizzes Realizados** (contemplando os 4 desafios do catálogo, incluindo *Primeiro Salário & Vida Adulta*, com aproveitamento médio consolidado).
- Tabela limpa de **Metas Financeiras** (valor alvo, valor guardado, progresso % e situação).
- **Conquistas em Chips Horizontais:** Substituir as 7 caixas altas por chips compactos e elegantes em linha (economizando espaço vertical para ótimo encaixe em folha A4), incluindo conquista empreendedora caso o aluno tenha projeto anunciado ou mantendo as 7 conquistas atuais em formato compacto.

### RF-05 (Assinatura Formal Personalizada & Otimização `@media print`)
- Bloco de assinaturas protegido contra quebra de página (`break-inside: avoid`):
  - **Esquerda:** `Prof. Fernando Silva` — *Prática de Pesquisa III • FAISP - Faculdade Interativa de São Paulo*
  - **Direita:** `[Nome do Estudante]` — *Estudante Participante • Matrícula PA-XXXXX*
- Rodapé institucional discreto com selo da FAISP / PoupApp e código de autenticidade.
- `@media print` rigoroso em A4 portrait, fundo branco puro, borda fina `#0f172a`, ocultando menus, botões e alertas de tela.

### RF-06 (Qualidade e Segurança)
- Sanitização XSS com `htmlspecialchars`, preservação total do modo logado (banco MySQL) e modo convidado (sessão/demo), e 100% de aprovação em `php tests/test_runner.php`.

## 3. Arquivos de Referência
- `relatorio.php`
- `specs/README.md`
- `tests/test_runner.php`
