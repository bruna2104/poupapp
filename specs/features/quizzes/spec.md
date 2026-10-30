# 🏆 Especificação: Quizzes e Motor de Avaliação

## 1. Objetivo
Oferecer desafios temáticos interativos com feedback pedagógico imediato para consolidar conceitos de educação financeira do Ensino Médio e premiar o progresso do aluno com XP.

## 2. Requisitos Funcionais
- **RF-01 (Catálogo de Quizzes):**
  - Quiz 1: Básico de Poupança (Fácil, +20 XP).
  - Quiz 2: Consumo Consciente (Fácil, +25 XP).
  - Quiz 3: Juros e Investimentos (Médio, +30 XP).
- **RF-02 (Interface do Quiz):**
  - Barra de progresso visual de perguntas (ex: Pergunta 1 de 3).
  - Contador de acertos em tempo real.
  - Bloqueio de cliques duplos após selecionar uma opção.
- **RF-03 (Feedback Didático):**
  - Resposta correta destacada em verde com explicação conceitual.
  - Resposta incorreta destacada em vermelho, revelando a alternativa correta e o porquê.
- **RF-04 (Persistência e Recompensa):**
  - Chamada assíncrona (Fetch API / POST) para registrar a pontuação e creditar o XP na tabela `historico_quiz` e `usuarios`.
  - Sinalização de "Concluído" no catálogo de quizzes.

## 3. Arquivos de Referência
- `quizzes.php`
- `jogar_quiz.php`
- `conexao.php` (`historico_quiz`)
