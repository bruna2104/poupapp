# 🚀 Especificação: Simulador do Futuro (Redesign Minimalista)

## 1. Objetivo
Redesenhar a página `simulador.php` com estética minimalista "Jovem Adulto", eliminando recarregamentos de página (recálculo 100% dinâmico em client-side), unificando caixas pesadas em componentes fluidos e introduzindo barra visual proporcional para a Regra 50-30-20.

## 2. Requisitos de Design & UX

### RF-01 (Seletor de Abas Estilo Segmented Control)
- Alternador de abas moderno, arredondado e fluido (estilo iOS/Stripe):
  - `[ ⚡ O Efeito do Lanche ]  [ ⚖️ Regra 50-30-20 da Mesada ]`
  - Transição suave entre abas sem reload.

### RF-02 (Simulador Diário 100% em Tempo Real)
- Entrada interativa: botões rápidos (`R$ 2`, `R$ 5`, `R$ 10`, `R$ 15`) e campo numérico sincronizados via JavaScript sem submeter formulário.
- Projeção em 3 colunas limpas:
  - **6 Meses:** Total acumulado e rendimento.
  - **1 Ano:** Total acumulado e rendimento.
  - **Fim do Ensino Médio (3 Anos):** Total acumulado com destaque sutil para o lucro dos juros compostos.
- Bloco de ação enxuto: sugestões práticas (CNH, notebook, formatura) e botão direto `Criar meta com esse valor →`.

### RF-03 (Regra 50-30-20 com Barra Proporcional Segmentada)
- Entrada de renda mensal (mesada, freelance, estágio) com recálculo instantâneo via JS.
- Barra visual única horizontal segmentada em 3 partes proporcionais:
  - 50% Necessidades (Azul Ardósia `#1e293b`)
  - 30% Desejos e Lazer (Âmbar `#f59e0b`)
  - 20% Seu Futuro / Metas (Verde Esmeralda `#22c55e`)
- 3 colunas limpas abaixo da barra exibindo valores exatos em R$ e micro-descrições objetivas.
- Dica de Ouro em 1 linha destacando o conceito de "Pague a si mesmo primeiro".

## 3. Arquivos de Referência
- `simulador.php`
- `style.css`
- `specs/README.md`
