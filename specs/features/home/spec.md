# 🏠 Especificação: Página Inicial (Home) - Redesign Minimalista "Jovem Adulto"

## 1. Objetivo
Redesenhar a `index.php` com estética minimalista e clean (estilo Fintech/Notion), reduzindo poluição visual e traduzindo a transição do estudante do Ensino Médio para a vida adulta ("sério, mas nem tanto").

## 2. Requisitos de Design & UX
- **RF-01 (Hero Clean & Conceitual):**
  - Tipografia de alto impacto: *"Do primeiro bico à sua independência: aprenda a cuidar do seu dinheiro antes que a vida adulta te cobre."*
  - Badge discreto: *"Educação Financeira • Ensino Médio"*.
  - Apenas 2 CTAs com hierarquia clara:
    - Primário: `Criar minha primeira meta →` (vai para `metas.php`).
    - Secundário: `Simular meu futuro` (vai para `simulador.php`).
  - Métricas chave em linha discreta (3 pilares: Metas ativas, Regra 50-30-20, Quizzes práticos).
- **RF-02 (Seção de Transição: "O que muda nessa fase?"):**
  - Grid minimalista de 3 cards conceituais:
    1. 🎒 *Mesada & Bicos:* Parar de ver o dinheiro evaporar no primeiro final de semana.
    2. 💼 *Primeiro Trabalho:* Entender o valor da hora trabalhada e evitar dívidas no cartão.
    3. 🎓 *Faculdade & Independência:* Conquistar CNH, formatura ou morar sozinho sem aperto.
- **RF-03 (Módulos Rápidos - Sem listas longas):**
  - 3 cartões modulares compactos com ícone, título, frase única e seta interativa:
    - 🎯 *Metas Claras:* Defina prazos e acompanhe o cofrinho.
    - 🚀 *Simulador do Futuro:* O efeito de poupar R$ 5 por dia até o 3º ano.
    - 🏆 *Desafios & Ranking:* Teste seus conhecimentos e dispute com a turma.
- **RF-04 (Insight do Dia - Pílula Minimalista):**
  - Substituir o bloco amarelo pesado por um card clean, com tipografia legível, destacando a Regra dos 10% e link discreto para as demais dicas.
- **RF-05 (Acolhimento do Usuário Logado):**
  - Se logado, manter barra personalizada sutil com nome, nível e XP.

## 3. Arquivos de Referência
- `index.php`
- `style.css`
- `specs/README.md`
