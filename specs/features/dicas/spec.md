# 💡 Especificação: Dicas Financeiras e Microlearning (Redesign Editorial Minimalista)

## 1. Objetivo
Redesenhar o catálogo (`dicas.php`) e a página de leitura (`ver_dica.php`) com estética editorial minimalista "Jovem Adulto" (paleta `#0f172a` / `#1e293b`, estilo revista fintech/Medium), eliminando excesso de cores e duplicações, adicionando busca instantânea, controle de leituras concluídas e novo guia de transição para a vida adulta.

## 2. Requisitos Funcionais e de UX

### RF-01 (Cabeçalho Editorial & Leitura em Destaque sem Duplicação)
- Painel superior em azul ardósia escuro (`#0f172a` / `#1e293b`):
  - Indicador de progresso de leitura (`X de 9 guias lidos`) com barra fina (6px).
  - Card integrado ou banner limpo da **Leitura em Destaque**: Guia #9 **"Primeiro Salário & Conta Digital sem Taxas"** (`Vida Adulta`, `3 min`), sem duplicar este item no grid inferior de 8 cards.

### RF-02 (Busca Rápida + Filtros Discretos em Pill Switcher)
- Campo de busca minimalista (*"Buscar por cartão, Pix, orçamento..."*) com filtragem em tempo real por título, resumo e categoria.
- Filtros discretos em linha (`Todos`, `Poupança`, `Consumo`, `Planejamento`, `Hábitos`, `Investimentos`, `Vida Adulta`) combináveis com a busca.
- Estado vazio elegante quando nenhum guia corresponder ao filtro/busca.

### RF-03 (Grid Uniforme e Minimalista de 2 Colunas)
- Eliminar bordas superiores coloridas grossas (4px) e badges de cores gritantes.
- Todos os 8 cards do grid seguem estética limpa e consistente (fundo branco, borda `#e2e8f0`, hover sutil):
  - **Topo:** Ícone discreto + metadado sutil (`Categoria • X min`).
  - **Corpo:** Título nítido e resumo objetivo.
  - **Rodapé:** Se não lido → `+10 XP ao concluir` + `Ler guia →`; se já lido → `✓ Concluído` em verde esmeralda suave.

### RF-04 (Novo Guia #9 — Transição para a Vida Adulta)
- Adicionar em `dicas.php` e `ver_dica.php` o guia #9:
  - **Título:** *Primeiro Salário & Conta Digital sem Taxas*
  - **Categoria:** *Vida Adulta*
  - **Tempo:** *3 min*
  - **Conteúdo:** Como escolher conta jovem/digital sem anuidade, o que observar no primeiro salário/estágio (líquido vs. bruto), cuidado com limites pré-aprovados e organização de entrada fixa.
  - **Desafio Prático:** Verificar tarifas da conta atual (ou simular uma conta digital gratuita) e definir qual percentual do primeiro pagamento irá para a meta no PoupApp.

### RF-05 (Experiência de Leitura Refinada em `ver_dica.php`)
- Tipografia editorial confortável (largura focada, line-height generoso).
- Substituir a caixa amarela pesada (`.desafio-box` amarelo) por bloco editorial minimalista (fundo `#f8fafc`, borda esquerda fina `#0f172a`).
- Remover `alert()` nativo do navegador: ao concluir a leitura, exibir feedback inline elegante e atualizar o estado visual do botão.
- **Rastreamento de Leituras (`$_SESSION['dicas_lidas']`):**
  - Registrar o ID da dica concluída na sessão (`$_SESSION['dicas_lidas'][$id_dica] = true`), evitando creditar XP duplicado na mesma dica e refletindo `✓ Concluído` em `dicas.php` e na própria `ver_dica.php`.
- **Fluxo Contínuo:** Exibir link discreto **`Próxima leitura →`** no rodapé do artigo apontando para o próximo guia disponível.

### RF-06 (Qualidade e Vocabulário)
- Manter vocabulário jovem-adulto adequado (sem "bico"/"bicos" ou gírias informais).
- Todos os testes em `php tests/test_runner.php` devem passar com 100% de sucesso.

## 3. Arquivos de Referência
- `dicas.php`
- `ver_dica.php`
- `specs/README.md`
- `tests/test_runner.php`
