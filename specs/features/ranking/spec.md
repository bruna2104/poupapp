# 🥇 Especificação: Ranking da Turma (Redesign Minimalista)

## 1. Objetivo
Redesenhar `ranking.php` com estética minimalista "Jovem Adulto" (paleta `#0f172a` / `#1e293b`, estilo Fintech/Notion clean), unificando o painel de duelo e impacto coletivo no topo, refinando o pódio sem excesso de cores, enxugando a tabela para 4 colunas essenciais e sincronizando o guia retrátil de pontuação XP com os valores reais de todos os módulos.

## 2. Requisitos Funcionais e de UX

### RF-01 (Painel Unificado em `#0f172a`: Seu Duelo + Impacto da Escola)
- Painel único em azul ardósia escuro (`#0f172a` / `#1e293b`), sem marca d'água de emoji e sem cores do tema antigo (`#1e3c72`):
  - **Bloco Principal (Duelo):**
    - Se logado: exibe posição atual (`#X`), XP atual e quantos XP faltam para ultrapassar o colega imediatamente acima (ou mensagem de liderança se for `#1`), com CTA limpo `Subir no ranking →` (`quizzes.php`).
    - Se visitante: exibe convite enxuto para entrar ou criar conta (`login.php` / `cadastro.php`).
  - **Rodapé Interno do Painel (Impacto Coletivo em linha discreta):**
    - 3 métricas limpas sem caixas coloridas: `Total poupado pela escola` (R$), `Quizzes concluídos` e `Metas realizadas`.

### RF-02 (Pódio Minimalista Top 3)
- 3 cards limpos em fundo branco (`#ffffff`) com borda sutil (`#e2e8f0`) e acento superior fino (3px) em ouro, prata e bronze discretos (eliminando o bloco amarelo vibrante).
- Cada card exibe medalha/posição, avatar discreto, nome, série sutil, nível e XP em destaque.

### RF-03 (Pill Switcher por Série + Tabela Enxuta de 4 Colunas)
- Filtros instantâneos em JS estilo Pill Switcher sem excesso de emojis: `[ Geral ]` `[ 1º Ano ]` `[ 2º Ano ]` `[ 3º Ano ]`.
- Tabela limpa, respirada e responsiva com **4 colunas essenciais**:
  1. **Posição** (`🥇`, `🥈`, `🥉`, `#4`... recalculadas dinamicamente no filtro)
  2. **Estudante** (avatar discreto + nome + série sutil abaixo + tag `Você` quando aplicável)
  3. **Nível** (título e emblema de `calcular_nivel()`)
  4. **XP Total** (alinhado à direita)
- Linha do estudante logado destacada com fundo suave esmeralda (`#f0fdf4`) e borda esquerda fina.

### RF-04 (Guia Retrátil "Como Ganhar XP" — Valores Sincronizados)
- Bloco discreto e expansível (`<details>` fechado por padrão) com os valores reais de XP do PoupApp:
  - 🏆 Quizzes: `+20` a `+35 XP`
  - 💼 Publicar na Vitrine Empreendedora (`negocios.php`): `+25 XP`
  - 🎯 Criar nova meta (`metas.php`): `+20 XP`
  - 💰 Registrar aporte em meta (`metas.php`): `+15 XP`
  - 💡 Concluir leitura de guia (`ver_dica.php`): `+10 XP`
  - ✨ Criar conta (`cadastro.php`): `+10 XP`

### RF-05 (Segurança e Qualidade)
- Sanitização XSS com `htmlspecialchars`, vocabulário jovem-adulto adequado e 100% de aprovação em `php tests/test_runner.php`.

## 3. Arquivos de Referência
- `ranking.php`
- `conexao.php` (`calcular_nivel`)
- `specs/README.md`
- `tests/test_runner.php`
