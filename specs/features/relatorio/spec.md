# 📄 Especificação: Relatório / Certificado de Desempenho Escolar

## 1. Objetivo
Gerar um documento acadêmico consolidado e imprimível que comprove a participação, evolução e aproveitamento do estudante no programa de educação financeira do PoupApp, ideal para avaliação docente em ambiente universitário e escolar.

## 2. Requisitos Funcionais
- **RF-01 (Identificação do Aluno):** Exibir Nome, E-mail, Data de Início e Data de Emissão do documento.
- **RF-02 (Consolidação de Gamificação):** Exibir Nível de Aprendizado alcançado (com insígnia correspondente) e Total de Pontos XP acumulados.
- **RF-03 (Desempenho em Quizzes):** Tabela com os quizzes realizados, porcentagem de acertos e XP ganho.
- **RF-04 (Economia e Metas):** Total financeiro acumulado em metas, quantidade de metas ativas e metas concluídas.
- **RF-05 (Medalhas Conquistadas):** Grade com as conquistas/badges desbloqueadas.
- **RF-06 (Formatação para Impressão / PDF):**
  - Botão de impressão com disparo de `window.print()`.
  - Estilos CSS `@media print` para ocultar cabeçalho de navegação, botões e garantir layout limpo em folha A4.
  - Campo formal de assinatura: *"Professor / Avaliador Responsável"* e *"Aluno Participante"*.
- **RF-07 (Navegação):** Link acessível no menu principal (`header.php`).

## 3. Arquivos de Referência
- `relatorio.php`
- `header.php`
- `style.css`
