# 💼 Especificação: Vitrine Empreendedora (Meu Primeiro Negócio)

## 1. Objetivo
Oferecer aos estudantes do Ensino Médio um laboratório prático de microempreendedorismo escolar (alinhado ao eixo estruturante de Empreendedorismo dos Itinerários Formativos da BNCC). Permite cadastrar produtos caseiros (brigadeiros, salgados, rifas, artesanatos), calcular margem de lucro real e planejar o reinvestimento de lucros.

## 2. Requisitos de Negócio e Funcionais

### RF-01 (Ajuste de Vocabulário Geral)
- Substituir o termo informal "bicos" por "freelances", "trabalhos autônomos" ou "projetos de renda extra" em todas as telas da aplicação (`index.php`, `simulador.php`, `ver_dica.php`, etc.).

### RF-02 (Vitrine de Mini-Negócios Escolares)
- Exibição de cards de produtos ofertados pelos estudantes:
  - Título do produto (ex: *Brigadeiros Gourmet da Mari*)
  - Estudante e Turma (ex: *Mariana Souza • 3º Ano A*)
  - Preço de Venda (ex: *R$ 3,00*)
  - Categoria (Doces, Salgados, Artesanato, Formatura, Serviços)
  - Botão de Contato / Reservar (link direto para WhatsApp ou indicação de ponto no intervalo)

### RF-03 (Calculadora Didática de Lucro & Capital de Giro)
- Ferramenta interativa de precificação e aprendizado financeiro:
  - Entrada: Custo total de ingredientes/material e quantidade produzida (calcula custo unitário).
  - Entrada: Preço de venda pretendido por unidade.
  - Saída: Lucro bruto por unidade, Margem percentual (%) e Ponto de Equilíbrio.
  - Regra de Ouro do Reinvestimento: Sugere a divisão ideal do lucro (50% para Capital de Giro/Recompra e 50% para poupar na Meta do PoupApp).

### RF-04 (Cadastro de Novos Produtos)
- Formulário simples para o aluno anunciar seu produto na vitrine escolar.
- Persistência em banco relacional (`produtos_negocio`) com auto-migração ou sessão contingencial.

### RF-05 (Integração de Navegação)
- Inclusão do link "💼 Meu Negócio" ou "🛍️ Vitrine Jovem" no `header.php`.

## 3. Arquivos de Referência
- `negocios.php`
- `header.php`
- `index.php`
- `simulador.php`
- `conexao.php`
- `tests/test_runner.php`
- `specs/README.md`
