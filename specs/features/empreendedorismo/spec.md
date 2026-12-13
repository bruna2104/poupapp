# 💼 Especificação: Vitrine Empreendedora (Redesign Minimalista)

## 1. Objetivo
Redesenhar `negocios.php` com estética minimalista "Jovem Adulto" (paleta `#0f172a` / `#1e293b`, estilo Fintech/Marketplace clean), eliminando a rolagem excessiva de blocos empilhados através de abas reais em Pill Switcher, gaveta oculta para cadastro de produtos, filtros instantâneos sem reload e modal elegante de contato.

## 2. Requisitos Funcionais e de UX

### RF-01 (Cabeçalho Compacto em `#0f172a` & Abas Reais em Pill Switcher)
- Cabeçalho clean em azul ardósia escuro (`#0f172a` / `#1e293b`):
  - Contexto: *"Empreendedorismo Jovem • BNCC"*, título enxuto, contador de projetos ativos na escola e botão **`+ Anunciar produto`** (que abre a gaveta de cadastro).
- Alternador real de visualização estilo Pill Switcher (sem recarregamento de página):
  - `[ 🛍️ Vitrine Escolar ]` (aba padrão ativa)
  - `[ 🧮 Calculadora de Lucro ]`

### RF-02 (Aba 1: Vitrine Escolar Clean e Filtragem Instantânea)
- Filtros por categoria em JavaScript instantâneo (sem reload de página e sem quebra de `&` na URL): `Todos`, `Doces & Bolos`, `Salgados`, `Formatura & Rifas`, `Artesanatos & Itens`, `Serviços & Freelances`.
- Estado vazio elegante com botão de reset/anunciar quando uma categoria não tiver itens.
- Cards minimalistas em grid responsivo:
  - **Topo:** Categoria sutil + preço de venda em destaque.
  - **Corpo:** Título claro, autor + turma e descrição objetiva.
  - **Rodapé:** Linha única e sutil de transparência didática (`Custo R$ X,XX • Margem XX%`) sem caixa tracejada pesada + botão limpo **`Ver contato`**.

### RF-03 (Modal Minimalista de Contato — Sem `alert()`)
- Ao clicar em **`Ver contato`** em qualquer card, abrir um modal limpo e acessível (com fechamento por botão, clique fora ou tecla `ESC`) exibindo nome do produto, autor/turma, preço e informações de contato/local de retirada no intervalo.

### RF-04 (Aba 2: Calculadora de Lucro & Ponte para Anúncio)
- Recálculo instantâneo via JavaScript de: Custo Unitário, Lucro por Unidade, Margem de Lucro (%), Ponto de Equilíbrio (Break-Even) e Regra de Ouro 50/50 (Capital de Giro vs. Meta no PoupApp) com barra visual proporcional limpa.
- Botão prático **`Anunciar com esses valores →`** que abre a gaveta de cadastro já preenchendo automaticamente os campos `custo_unitario` e `preco_venda` com os valores simulados.

### RF-05 (Gaveta de Cadastro Oculta por Padrão)
- O formulário de anúncio (`POST acao=cadastrar_produto`) permanece oculto por padrão e expande suavemente ao clicar em **`+ Anunciar produto`** (ou via ponte da calculadora, ou se houver erro de validação no envio).
- Preserva 100% da persistência em banco (`produtos_negocio`), fallback em sessão (`$_SESSION['guest_produtos']`) e recompensa de `+25 XP`.

### RF-06 (Vocabulário e Qualidade)
- Manter vocabulário jovem-adulto adequado (proibido "bico"/"bicos").
- Todos os testes automatizados em `php tests/test_runner.php` devem passar com 100% de sucesso (64/64).

## 3. Arquivos de Referência
- `negocios.php`
- `conexao.php` (`produtos_negocio`, `calcular_lucro_negocio`)
- `specs/README.md`
- `tests/test_runner.php`
