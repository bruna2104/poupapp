# 🏆 Especificação: Quizzes e Motor de Avaliação (Redesign Minimalista)

## 1. Objetivo
Redesenhar o catálogo (`quizzes.php`) e alinhar visualmente a tela de execução (`jogar_quiz.php`) à estética minimalista "Jovem Adulto" (paleta azul ardósia `#0f172a` / `#1e293b`, estilo Notion/Fintech), transformando a experiência em uma trilha clara de domínio financeiro para a transição do Ensino Médio à vida adulta.

## 2. Requisitos Funcionais e de UX

### RF-01 (Painel de Trilha de Domínio no Topo)
- Header compacto e sofisticado em azul ardósia escuro (`#0f172a` / `#1e293b`):
  - Indicador de conclusão da trilha (ex: `X de 4 desafios dominados`) com barra fina de progresso (6px).
  - Duas métricas discretas: *XP ganho nos quizzes* e *Aproveitamento médio* (%).

### RF-02 (Filtros Discretos em Pill Switcher)
- Seletor client-side estilo segmented control / pill switcher:
  - `[ Todos ]` `[ Pendentes ]` `[ Concluídos ]`
- Filtragem instantânea via JavaScript sem recarregamento de página, exibindo estado vazio elegante caso não haja itens no filtro.

### RF-03 (Grid Clean de 2 Colunas no Catálogo)
- Layout responsivo em 2 colunas no desktop e 1 coluna no mobile.
- Cada card deve eliminar excesso de badges coloridos e apresentar:
  - **Topo:** Ícone minimalista, nível textual discreto (`Básico` • `Intermediário` • `Vida Adulta`) e tag sutil de recompensa (`+XX XP`).
  - **Corpo:** Título claro e micro-descrição de 1 linha.
  - **Rodapé:**
    - Se pendente: `3 perguntas • ~2 min` + ação `Começar →`.
    - Se concluído: melhor aproveitamento real consultado do banco/sessão (ex: `✓ Melhor nota: 3/3`) + ação discreta `Refazer`.

### RF-04 (Catálogo Expandido com 4º Desafio: Vida Adulta)
- **Quiz 1:** Básico de Poupança (`Básico`, +20 XP, 3 perguntas).
- **Quiz 2:** Consumo Consciente (`Básico`, +25 XP, 3 perguntas).
- **Quiz 3:** Juros e Investimentos (`Intermediário`, +30 XP, 3 perguntas).
- **Quiz 4 (Novo):** Primeiro Salário & Vida Adulta (`Vida Adulta`, +35 XP, 3 perguntas):
  1. Diferença entre salário bruto e salário líquido (descontos como INSS no primeiro estágio/Jovem Aprendiz).
  2. Prevenção contra golpes digitais/PIX e crédito fácil abusivo.
  3. Separação entre dinheiro pessoal e finanças de um freelance ou pequeno negócio.
- Sincronizar o Quiz 4 no catálogo de referência de `relatorio.php`.

### RF-05 (Alinhamento Minimalista de `jogar_quiz.php`)
- Aplicar a mesma paleta `#0f172a` / `#1e293b`, barra de progresso fina (6px), alternativas limpas com ótimo respiro visual, feedback didático sutil (verde esmeralda para acertos / vermelho suave para erros) e tela final minimalista.
- Preservar integralmente o endpoint POST/AJAX que grava em `historico_quiz`, credita XP em `usuarios` e atualiza a sessão (inclusive salvando melhor pontuação na sessão em modo convidado).

### RF-06 (Vocabulário Formal e Qualidade)
- Proibido o uso de termos informais como "bico"/"bicos" ou "rolê".
- Todos os testes automatizados em `php tests/test_runner.php` devem passar com 100% de sucesso.

## 3. Arquivos de Referência
- `quizzes.php`
- `jogar_quiz.php`
- `relatorio.php`
- `specs/README.md`
- `tests/test_runner.php`
