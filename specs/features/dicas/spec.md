# 💡 Especificação: Dicas Financeiras e Microlearning

## 1. Objetivo
Apresentar artigos curtos de leitura rápida (2 a 4 minutos) sobre conceitos essenciais de finanças pessoais para adolescentes, com filtros temáticos e desafios práticos.

## 2. Requisitos Funcionais
- **RF-01 (Dica em Destaque):** Exibição da dica principal da semana na home e no topo do catálogo de dicas.
- **RF-02 (Filtros por Categoria):** Filtragem dinâmica no client-side via JavaScript por:
  - Poupança
  - Consumo Consciente
  - Planejamento
  - Hábitos
  - Investimentos
- **RF-03 (Página de Leitura Completa):** Exibição do artigo estruturado, tempo estimado de leitura e caixinha destacada com o "Desafio Prático do Dia".
- **RF-04 (Conclusão e Recompensa):** Botão "✓ Concluir leitura" que credita +10 XP para o estudante logado via requisição assíncrona.

## 3. Arquivos de Referência
- `dicas.php`
- `ver_dica.php`
- `style.css` (classes `.card-dica`, `.desafio-box`, `.filter-btn`)
