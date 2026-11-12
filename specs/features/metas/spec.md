# 🎯 Especificação: Minhas Metas Financeiras (Redesign Minimalista)

## 1. Objetivo
Redesenhar a página `metas.php` com estética minimalista "Jovem Adulto" (estilo Caixinhas do Nubank/Apple Wallet), reduzindo drasticamente a altura vertical e a densidade de texto dos cartões, mantendo total clareza do progresso e incentivo ao hábito de poupar.

## 2. Requisitos de Design & UX

### RF-01 (Painel de Resumo do Cofrinho no Topo)
- Barra de cabeçalho limpa e sofisticada:
  - Total geral guardado em destaque tipográfico (`R$ XXX,XX`).
  - Quantidade de metas ativas e percentual global de conclusão.
  - Botão de ação: `[+ Nova Meta]`, que abre suavemente a gaveta de criação de metas.

### RF-02 (Cartões de Metas Compactos e Modernos)
- Layout modular e enxuto:
  - Cabeçalho: Ícone temático + Nome da Meta e badge discreto de percentual (`XX%`).
  - Números principais: `R$ Guardado` de `R$ Total`.
  - Barra de progresso fina e elegante (6px) em gradiente verde/azul escuro.
  - Previsão em 1 linha sutil: *"Faltam R$ XXX (aprox. X meses a R$ Y/mês)"*.

### RF-03 (Aporte Rápido de 1 Clique)
- Ações rápidas de depósito para incentivar o hábito diário:
  - Botões rápidos: `[+ R$ 10]` `[+ R$ 20]` e campo para valor personalizado.
  - Recompensa de +15 XP com confirmação sutil.

### RF-04 (Extrato Retrátil e Fechado por Padrão)
- O histórico de depósitos fica recolhido por padrão:
  - Trigger limpo: `🕒 Extrato (X depósitos)` que expande apenas sob clique do aluno.
  - Listagem compacta com data/hora (`d/m/Y H:i`) e valor depositado.

### RF-05 (Gaveta de Nova Meta Oculta por Padrão)
- O formulário para criar nova meta não fica ocupando espaço vertical na tela principal.
- É exibido como uma gaveta/card expansível somente quando o estudante clica em `+ Nova Meta`.

### RF-06 (Conquistas em Chips Horizontais)
- Substituição dos 4 cartões pesados por uma barra sutil de insígnias/chips horizontais (`🌱 Primeiro Passo`, `🎯 Clube dos 100`, `📋 Visionário`, `👑 Mestre da Poupança`), identificando quais já foram desbloqueadas.

## 3. Arquivos de Referência
- `metas.php`
- `style.css`
- `specs/README.md`
