# 🏠 Especificação: Página Inicial (Home) - Redesign Minimalista "Jovem Adulto"

## 1. Objetivo
Consolidar a `index.php` com estética minimalista "Jovem Adulto" (estilo Fintech/Notion), adotando a paleta de azul escuro profundo (`#0f172a` / `#1e293b`) e adicionando widgets interativos de alto valor prático sem poluição visual.

## 2. Requisitos de Design & UX
- **RF-01 (Hero Clean & Conceitual):**
  - Tipografia de alto impacto: *"Do primeiro freelance à sua independência: aprenda a cuidar do seu dinheiro antes que a vida adulta te cobre."*
  - 2 CTAs objetivos: Primário para Metas e Secundário para Simulador.
- **RF-02 (Seção de Transição: "O que muda nessa fase?"):**
  - Grid de 3 cards conceituais (Mesada & Freelances, Primeiro Trabalho, Faculdade & Liberdade).
- **RF-03 (Módulos Rápidos):**
  - 3 cartões modulares compactos com foco em usabilidade (Metas, Simulador e Quizzes).
- **RF-04 (Insight do Dia - Pílula Minimalista):**
  - Card elegante da Regra dos 10%.
- **RF-05 (Acolhimento do Usuário Logado):**
  - Banner personalizado discreto com Nível e XP.
- **RF-06 (Mini-Simulador Interativo de 1 Clique):**
  - Widget interativo integrado: botões de `R$ 3/dia`, `R$ 5/dia` e `R$ 10/dia` que recalculam dinamicamente via JS o valor acumulado em 1 e 3 anos (fim do Ensino Médio).
- **RF-07 (Metas Populares da Transição):**
  - 3 cards sutis com objetivos clássicos dos 15 aos 18 anos:
    1. 🎓 *Viagem de Formatura* (~R$ 1.200)
    2. 🚗 *Primeira CNH (Carteira de Motorista)* (~R$ 2.200)
    3. 💻 *Notebook para Estudos/Faculdade* (~R$ 2.800)
  - Links que direcionam para `metas.php`.
- **RF-08 (Micro-Diagnóstico Financeiro de 1 Pergunta):**
  - Pergunta rápida e interativa sobre hábitos financeiros com feedback instantâneo e recomendação de trilha sem recarregar a tela.
- **RF-09 (Faixa Comunitária Escolar):**
  - Barra sutil conectando a Home com o impacto coletivo e o Ranking da Turma.
- **RF-10 (Padronização da Paleta Global):**
  - Atualização do `style.css` para padronizar `--azul: #0f172a` e `--azul-escuro: #1e293b` em todo o ecossistema do PoupApp.

## 3. Arquivos de Referência
- `index.php`
- `style.css`
- `header.php`
- `specs/README.md`
