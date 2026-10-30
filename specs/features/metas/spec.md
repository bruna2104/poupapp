# 🎯 Especificação: Minhas Metas Financeiras

## 1. Objetivo
Permitir que os estudantes definam metas financeiras concretas (tênis, formatura, celular), acompanhem o progresso visualmente e realizem aportes com recompensas de XP.

## 2. Requisitos Funcionais
- **RF-01 (Criação de Metas):** Formulário para cadastrar Nome da Meta, Valor Total, Valor Inicial e Aporte Mensal previsto. Recompensa: +20 XP.
- **RF-02 (Barra de Progresso):** Exibir percentual concluído calculado por `(valor_guardado / valor_total) * 100`, limitado visualmente a 100%.
- **RF-03 (Cálculo de Tempo Estimado):** Calcular e exibir em quantos meses o aluno atingirá o objetivo com base no aporte mensal: `ceil(valor_restante / aporte_mensal)`.
- **RF-04 (Depósito / Aporte Rápido):** Campo numérico para adicionar saldo à meta imediatamente ("Guardar hoje"). Recompensa: +15 XP.
- **RF-05 (Conquistas / Badges):** Desbloqueio dinâmico de medalhas conforme marcos atingidos:
  - *Primeiro Passo*: R$ 10 acumulados.
  - *Clube dos 100*: R$ 100 acumulados.
  - *Visionário*: 2 ou mais metas criadas.
  - *Mestre da Poupança*: 100% de uma meta atingida.
- **RF-06 (Extrato de Aportes):** Histórico visual detalhado dos depósitos com data/hora formatada (`d/m/Y H:i`) e valor em `R$ XX,XX`, com suporte a banco de dados e contingência em sessão.

## 3. Arquivos de Referência
- `metas.php`
- `style.css` (classes `.meta-card`, `.progress-bar`, `.badge-card`)
