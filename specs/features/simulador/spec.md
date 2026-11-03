# 🚀 Especificação: Simulador do Futuro

## 1. Objetivo
Demonstrar na prática para os alunos o impacto dos juros compostos em pequenos hábitos diários ("Efeito do Lanche") e a organização orçamentária equilibrada ("Regra 50-30-20").

## 2. Requisitos Funcionais
- **RF-01 (Simulador Diário - Efeito do Lanche):**
  - Entrada: Valor diário economizado (ex: R$ 2,00, R$ 5,00, R$ 10,00).
  - Cálculo: Valor mensal = `valor_diario * 30`.
  - Projeção temporal: 6 meses, 1 ano e 3 anos (fim do Ensino Médio) considerando taxa média de CDI (~0.8% a.m.).
  - Exibição: Montante guardado bruto vs. Lucro gerado pelos juros compostos.
- **RF-02 (Calculadora 50-30-20 da Mesada):**
  - Entrada: Renda mensal recebida (mesada, freelance/trabalho autônomo, bolsa de estágio/jovem aprendiz).
  - Divisão:
    - 50% para Necessidades Básicas (transporte, material, lanche obrigatório).
    - 30% para Desejos e Lazer (jogos, cinema, açaí).
    - 20% para Futuro / Poupança (direcionado a metas no PoupApp).
- **RF-03 (Atalho para Ação):** Botão que encaminha o valor simulado para criação direta de meta em `metas.php`.

## 3. Arquivos de Referência
- `simulador.php`
- `style.css` (classes `.simulador-card`, `.resultado-grid`, `.tab-btn`)
