# 🥇 Especificação: Ranking da Turma (Hub de Gamificação Escolar)

## 1. Objetivo
Transformar a tela de ranking em um hub interativo de gamificação social escolar, estimulando a participação ativa e o engajamento coletivo através de pódio, filtros por série, métricas de impacto comunitário e metas de superação pessoal.

## 2. Requisitos Funcionais
- **RF-01 (Painel Pessoal de Duelo):**
  - Se o estudante estiver logado, exibir sua posição atual, seu XP e quantos XP faltam para ultrapassar o colega imediatamente acima no ranking.
  - Se estiver em 1º lugar, parabenizar pela liderança da escola.
  - Se convidado, convidar a criar conta ou fazer login para entrar no ranking.
- **RF-02 (Painel de Impacto Coletivo da Turma):**
  - Total financeiro acumulado por todos os estudantes em metas.
  - Total de quizzes concluídos pelos alunos.
  - Total de metas atingidas (100%).
- **RF-03 (Pódio dos Top 3 com Avatares Temáticos):**
  - 1º Lugar (Ouro), 2º Lugar (Prata) e 3º Lugar (Bronze) com avatares estilizados, pontuação em XP e insígnias.
- **RF-04 (Filtro por Ano Escolar):**
  - Abas/Botões de filtro client-side: "Geral da Escola", "1º Ano", "2º Ano", "3º Ano".
- **RF-05 (Tabela de Classificação):**
  - Posição (#1, #2, etc.), Nome do estudante, Série, Título do Nível, Medalhas conquistadas e XP Total.
  - Destaque visual na linha do aluno logado ("Você").
- **RF-06 (Guia Didático do XP):**
  - Tabela explicativa de "Como Ganhar XP no PoupApp" detalhando pontos por cada ação pedagógica (Quizzes, Aportes, Criação de Metas, Leitura de Dicas e Cadastro).

## 3. Arquivos de Referência
- `ranking.php`
- `style.css`
- `specs/README.md`
