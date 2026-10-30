# 🥇 Especificação: Ranking da Turma (Leaderboard)

## 1. Objetivo
Estimular o engajamento coletivo e a motivação intrínseca dos estudantes através de gamificação social, exibindo a classificação da turma baseada no XP acumulado.

## 2. Requisitos Funcionais
- **RF-01 (Pódio Top 3):** Destaque visual dos 3 estudantes com maior pontuação (1º Ouro, 2º Prata, 3º Bronze).
- **RF-02 (Tabela de Classificação):** Listagem ordenada decrescente por XP (`ORDER BY xp DESC`), exibindo:
  - Posição no ranking
  - Nome do aluno
  - Título/Emblema de nível correspondente
  - Total de XP
- **RF-03 (Destaque do Aluno Conectado):** Linha do estudante atualmente logado identificada visualmente com a tag "Você" e cor diferenciada.
- **RF-04 (Dados de Contingência):** Caso a turma tenha menos de 5 cadastros reais, exibir colegas de classe demonstrativos para manter a interface de pódio funcional e atraente durante avaliações.

## 3. Arquivos de Referência
- `ranking.php`
- `style.css` (classes `.podio-grid`, `.ranking-tabela`, `.ranking-linha.atual`)
