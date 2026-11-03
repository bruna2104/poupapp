<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

$msg_sucesso = '';
$msg_erro = '';

// Inicialização da lista de produtos contingencial na sessão
if (!isset($_SESSION['guest_produtos'])) {
    $_SESSION['guest_produtos'] = [
        [
            'id' => 1,
            'titulo' => 'Brigadeiros Gourmet da Mari (Ninho c/ Nutella & Belga)',
            'descricao' => 'Feitos com chocolate nobre e confeitos selecionados. Caixinha com 2 unidades ou venda individual fresquinha no intervalo.',
            'categoria' => 'Doces & Bolos',
            'icone' => '🍫',
            'aluno_nome' => 'Mariana Souza',
            'turma' => '3º Ano A',
            'custo_unitario' => 1.40,
            'preco_venda' => 3.50,
            'contato' => '(11) 98765-4321 (WhatsApp) • Bancada do pátio central'
        ],
        [
            'id' => 2,
            'titulo' => 'Trufas Caseiras Recheadas (Maracujá, Brigadeiro & Coco)',
            'descricao' => 'Casquinha crocante de chocolate meio amargo com recheio cremoso artesanal.',
            'categoria' => 'Doces & Bolos',
            'icone' => '🍬',
            'aluno_nome' => 'Lucas Oliveira',
            'turma' => '2º Ano B',
            'custo_unitario' => 1.80,
            'preco_venda' => 4.00,
            'contato' => 'Chamar no intervalo no Bloco B'
        ],
        [
            'id' => 3,
            'titulo' => 'Empadas Assadas de Frango c/ Requeijão & Queijo',
            'descricao' => 'Massa podre que derrete na boca, bem recheadas e quentinhas no primeiro intervalo.',
            'categoria' => 'Salgados',
            'icone' => '🥟',
            'aluno_nome' => 'Beatriz Lima',
            'turma' => '1º Ano C',
            'custo_unitario' => 2.20,
            'preco_venda' => 5.00,
            'contato' => 'Sala 14 ou WhatsApp (11) 97123-9988'
        ],
        [
            'id' => 4,
            'titulo' => 'Rifa Solidária da Formatura Terceirão 2026',
            'descricao' => 'Concorra a uma Cesta de Chocolates + Fone Bluetooth! Todo o valor arrecadado vai para a festa de formatura.',
            'categoria' => 'Formatura & Rifas',
            'icone' => '🎟️',
            'aluno_nome' => 'Comissão de Formatura',
            'turma' => '3º Ano B',
            'custo_unitario' => 0.00,
            'preco_venda' => 10.00,
            'contato' => 'Com qualquer representante do 3º B'
        ],
        [
            'id' => 5,
            'titulo' => 'Pulseiras Artesanais & Miçangas Customizadas',
            'descricao' => 'Feitas à mão com cordão reforçado e fecho ajustável. Monte com suas cores e iniciais.',
            'categoria' => 'Artesanatos & Itens',
            'icone' => '🎨',
            'aluno_nome' => 'Gabriela Santos',
            'turma' => '2º Ano A',
            'custo_unitario' => 2.00,
            'preco_venda' => 6.00,
            'contato' => 'Instagram @gabi.micangas / Sala 08'
        ]
    ];
}

// Processa cadastro de novo produto
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['acao']) && $_POST['acao'] === 'cadastrar_produto') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = trim($_POST['categoria'] ?? 'Outros');
    $turma = trim($_POST['turma'] ?? '');
    $contato = trim($_POST['contato'] ?? '');
    $custo_unitario = floatval($_POST['custo_unitario'] ?? 0);
    $preco_venda = floatval($_POST['preco_venda'] ?? 0);

    if (empty($titulo) || empty($turma) || empty($contato) || $preco_venda <= 0) {
        $msg_erro = "Por favor, preencha o título do produto, turma, contato e informe um preço de venda maior que zero.";
    } elseif ($custo_unitario < 0) {
        $msg_erro = "O custo unitário não pode ser negativo.";
    } else {
        $aluno_nome = $usuario_atual ? $usuario_atual['nome'] : 'Estudante Anônimo';
        $criado_em = date('Y-m-d H:i:s');
        $sucesso_salvar = false;

        if ($pdo) {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO produtos_negocio (usuario_id, titulo, descricao, categoria, custo_unitario, preco_venda, contato, turma, criado_em)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $usuario_id,
                    $titulo,
                    $descricao,
                    $categoria,
                    $custo_unitario,
                    $preco_venda,
                    $contato,
                    $turma,
                    $criado_em
                ]);
                $sucesso_salvar = true;

                // Concede XP caso usuário esteja logado
                if ($usuario_id) {
                    $stmt_xp = $pdo->prepare("UPDATE usuarios SET xp = xp + 25 WHERE id = ?");
                    $stmt_xp->execute([$usuario_id]);
                    $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + 25;
                }
            } catch (Exception $e) {
                // Em caso de falha de conexão com o banco, salva na sessão
                $sucesso_salvar = false;
            }
        }

        if (!$sucesso_salvar) {
            $novo_id = count($_SESSION['guest_produtos']) + 1;
            $_SESSION['guest_produtos'][] = [
                'id' => $novo_id,
                'titulo' => $titulo,
                'descricao' => $descricao,
                'categoria' => $categoria,
                'icone' => '💼',
                'aluno_nome' => $aluno_nome,
                'turma' => $turma,
                'custo_unitario' => $custo_unitario,
                'preco_venda' => $preco_venda,
                'contato' => $contato
            ];
            if ($usuario_atual) {
                $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + 25;
            }
        }

        $msg_sucesso = "🚀 Produto \"$titulo\" cadastrado com sucesso na Vitrine Escolar! (+25 XP pelo espírito empreendedor)";
    }
}

// Recupera lista de produtos (Banco + Exemplos de apoio)
$produtos = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT p.*, u.nome AS autor_nome
            FROM produtos_negocio p
            LEFT JOIN usuarios u ON p.usuario_id = u.id
            ORDER BY p.id DESC
        ");
        $produtos_db = $stmt->fetchAll();
        foreach ($produtos_db as $item) {
            $produtos[] = [
                'id' => $item['id'],
                'titulo' => $item['titulo'],
                'descricao' => $item['descricao'],
                'categoria' => $item['categoria'],
                'icone' => '✨',
                'aluno_nome' => $item['autor_nome'] ?: 'Estudante PoupApp',
                'turma' => $item['turma'],
                'custo_unitario' => (float)$item['custo_unitario'],
                'preco_venda' => (float)$item['preco_venda'],
                'contato' => $item['contato']
            ];
        }
    } catch (Exception $e) {}
}

// Se não houver produtos no banco, mescla ou utiliza a sessão
if (empty($produtos)) {
    $produtos = $_SESSION['guest_produtos'];
} else {
    // Garante que os exemplos didáticos também estejam acessíveis para inspiração
    foreach ($_SESSION['guest_produtos'] as $demo) {
        $produtos[] = $demo;
    }
}

// Filtro de categoria selecionada
$categoria_filtro = isset($_GET['cat']) ? trim($_GET['cat']) : 'todas';
if ($categoria_filtro !== 'todas' && !empty($categoria_filtro)) {
    $produtos = array_filter($produtos, function($p) use ($categoria_filtro) {
        return mb_strtolower($p['categoria']) === mb_strtolower($categoria_filtro);
    });
}

// Parâmetros da Calculadora
$calc_custo_lote = isset($_GET['calc_custo_lote']) ? floatval($_GET['calc_custo_lote']) : 35.00;
$calc_qtd_lote = isset($_GET['calc_qtd_lote']) ? intval($_GET['calc_qtd_lote']) : 25;
if ($calc_qtd_lote <= 0) $calc_qtd_lote = 1;
if ($calc_custo_lote < 0) $calc_custo_lote = 0.0;

$calc_custo_unitario = $calc_custo_lote / $calc_qtd_lote;
$calc_preco_venda = isset($_GET['calc_preco_venda']) ? floatval($_GET['calc_preco_venda']) : 3.50;
if ($calc_preco_venda <= 0) $calc_preco_venda = 3.50;

$metricas_calc = calcular_lucro_negocio($calc_custo_unitario, $calc_preco_venda);
$ponto_equilibrio = ($calc_preco_venda > 0) ? ceil($calc_custo_lote / $calc_preco_venda) : 0;
$faturamento_total_lote = $calc_qtd_lote * $calc_preco_venda;
$lucro_total_lote = max(0, $faturamento_total_lote - $calc_custo_lote);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Primeiro Negócio & Vitrine Escolar - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .negocios-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 16px;
            padding: 32px 28px;
            color: #ffffff;
            margin-bottom: 28px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.12);
        }

        .negocios-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(34, 197, 94, 0.18);
            border: 1px solid rgba(34, 197, 94, 0.35);
            color: #4ade80;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 12px;
        }

        .negocios-hero h1 {
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 10px;
            color: #ffffff;
        }

        .negocios-hero p {
            color: #94a3b8;
            font-size: 0.95rem;
            line-height: 1.6;
            max-width: 780px;
            margin-bottom: 20px;
        }

        .negocios-nav-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .negocios-tab-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #e2e8f0;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .negocios-tab-btn:hover {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }

        .negocios-tab-btn.active {
            background: #22c55e;
            border-color: #22c55e;
            color: #0f172a;
            font-weight: 700;
        }

        .alert-box {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Seção Calculadora Didática */
        .calc-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 26px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            margin-bottom: 30px;
        }

        .calc-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }

        @media (min-width: 860px) {
            .calc-grid {
                grid-template-columns: 1.1fr 1.3fr;
            }
        }

        .calc-input-group {
            margin-bottom: 16px;
        }

        .calc-input-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .calc-input-group .help-text {
            font-size: 0.78rem;
            color: #64748b;
            margin-top: 4px;
        }

        .calc-input-group input, .calc-input-group select {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
            font-weight: 600;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            transition: border-color 0.2s;
        }

        .calc-input-group input:focus, .calc-input-group select:focus {
            border-color: #22c55e;
            background: #ffffff;
        }

        .calc-result-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
        }

        .metric-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .metric-box {
            background: #ffffff;
            border-radius: 10px;
            padding: 14px 12px;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .metric-box span {
            display: block;
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 4px;
        }

        .metric-box strong {
            font-size: 1.25rem;
            color: #0f172a;
            font-weight: 800;
        }

        .metric-box.destaque-verde strong {
            color: #16a34a;
        }

        .metric-box.destaque-azul strong {
            color: #2563eb;
        }

        /* Regra de Reinvestimento 50-50 */
        .reinvest-box {
            background: #ffffff;
            border-left: 4px solid #22c55e;
            border-radius: 10px;
            padding: 16px;
            border-top: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            margin-top: 14px;
        }

        .reinvest-box h4 {
            font-size: 0.95rem;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 8px;
        }

        .reinvest-pills {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 10px;
        }

        .reinvest-pill-item {
            background: #f1f5f9;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.82rem;
        }

        .reinvest-pill-item strong {
            display: block;
            font-size: 1rem;
            color: #0f172a;
            margin-top: 2px;
        }

        /* Vitrine de Produtos */
        .vitrine-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
        }

        .filtros-categoria {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .filtro-pill {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            background: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
            transition: all 0.2s ease;
        }

        .filtro-pill:hover {
            border-color: #22c55e;
            color: #16a34a;
        }

        .filtro-pill.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        .vitrine-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .produto-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .produto-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        }

        .produto-topo {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .produto-cat-badge {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 12px;
            background: #f1f5f9;
            color: #475569;
            text-transform: uppercase;
        }

        .produto-preco-tag {
            font-size: 1.25rem;
            font-weight: 800;
            color: #16a34a;
        }

        .produto-titulo {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
            line-height: 1.35;
        }

        .produto-autor {
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .produto-desc {
            font-size: 0.88rem;
            color: #475569;
            line-height: 1.5;
            margin-bottom: 16px;
            flex-grow: 1;
        }

        .produto-didatico-info {
            background: #f8fafc;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.78rem;
            color: #64748b;
            margin-bottom: 14px;
            border: 1px dashed #cbd5e1;
        }

        .btn-contato-produto {
            display: block;
            text-align: center;
            background: #0f172a;
            color: #ffffff;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 700;
            transition: background 0.2s ease;
            cursor: pointer;
            border: none;
            width: 100%;
        }

        .btn-contato-produto:hover {
            background: #1e293b;
        }

        /* Formulário de Cadastro */
        .form-cadastro-box {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            margin-bottom: 30px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        @media (min-width: 640px) {
            .form-row-2 {
                grid-template-columns: 1fr 1fr;
            }
            .form-row-3 {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        .btn-submit-negocio {
            background: #22c55e;
            color: #0f172a;
            font-weight: 800;
            font-size: 0.95rem;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit-negocio:hover {
            background: #16a34a;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include 'header.php'; ?>

        <?php if (!empty($msg_sucesso)): ?>
            <div class="alert-box alert-success"><?php echo htmlspecialchars($msg_sucesso); ?></div>
        <?php endif; ?>

        <?php if (!empty($msg_erro)): ?>
            <div class="alert-box alert-danger"><?php echo htmlspecialchars($msg_erro); ?></div>
        <?php endif; ?>

        <!-- Hero: Vitrine & Laboratório Empreendedor -->
        <section class="negocios-hero">
            <span class="negocios-hero-badge">💼 BNCC • Itinerários Formativos • Empreendedorismo Escolar</span>
            <h1>Meu Primeiro Negócio: Vitrine & Precificação</h1>
            <p>
                Transforme ideias, habilidades e projetos escolares em renda de verdade. Calcule seus custos com precisão, descubra sua margem de lucro real e anuncie seus produtos para a comunidade escolar!
            </p>
            <div class="negocios-nav-tabs">
                <a href="#vitrine" class="negocios-tab-btn active">🛍️ Vitrine Escolar</a>
                <a href="#calculadora" class="negocios-tab-btn">🧮 Calculadora de Lucro</a>
                <a href="#anunciar" class="negocios-tab-btn">➕ Anunciar Produto</a>
            </div>
        </section>

        <!-- Seção 1: Calculadora Didática de Lucro & Capital de Giro (RF-03) -->
        <section id="calculadora" class="calc-card">
            <div style="margin-bottom: 20px;">
                <h2 style="font-size: 1.35rem; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                    🧮 Calculadora Didática de Lucro & Capital de Giro
                </h2>
                <p style="font-size: 0.88rem; color: #64748b;">
                    Aprenda a regra de ouro: nunca misture o faturamento total com o seu lucro pessoal. Separe o dinheiro para recomprar os materiais!
                </p>
            </div>

            <div class="calc-grid">
                <!-- Painel de Inputs -->
                <form id="calc-form" method="GET" action="negocios.php#calculadora">
                    <input type="hidden" name="cat" value="<?php echo htmlspecialchars($categoria_filtro); ?>">

                    <div class="calc-input-group">
                        <label for="calc_custo_lote">1. Custo Total do Lote / Receita (R$):</label>
                        <input type="number" step="0.50" min="0" id="calc_custo_lote" name="calc_custo_lote" value="<?php echo number_format($calc_custo_lote, 2, '.', ''); ?>" oninput="recalcularTempoReal()">
                        <div class="help-text">Ex: Total gasto com leite condensado, chocolate, caixinhas e confeitos (R$ 35,00).</div>
                    </div>

                    <div class="calc-input-group">
                        <label for="calc_qtd_lote">2. Rendimento / Quantidade Produzida (unidades):</label>
                        <input type="number" step="1" min="1" id="calc_qtd_lote" name="calc_qtd_lote" value="<?php echo (int)$calc_qtd_lote; ?>" oninput="recalcularTempoReal()">
                        <div class="help-text">Ex: Rendeu 25 brigadeiros gourmet ou 15 trufas.</div>
                    </div>

                    <div class="calc-input-group">
                        <label for="calc_preco_venda">3. Preço de Venda Pretendido (R$ por unidade):</label>
                        <input type="number" step="0.25" min="0.10" id="calc_preco_venda" name="calc_preco_venda" value="<?php echo number_format($calc_preco_venda, 2, '.', ''); ?>" oninput="recalcularTempoReal()">
                        <div class="help-text">Ex: R$ 3,50 por unidade vendida no recreio.</div>
                    </div>

                    <noscript>
                        <button type="submit" class="negocios-tab-btn active" style="margin-top: 10px;">Calcular</button>
                    </noscript>
                </form>

                <!-- Painel de Resultados Didáticos -->
                <div class="calc-result-panel">
                    <div class="metric-cards-grid">
                        <div class="metric-box">
                            <span>Custo Unitário</span>
                            <strong id="out-custo-unit">R$ <?php echo number_format($metricas_calc['custo_unitario'], 2, ',', '.'); ?></strong>
                        </div>
                        <div class="metric-box destaque-azul">
                            <span>Lucro por Unidade</span>
                            <strong id="out-lucro-unit">R$ <?php echo number_format($metricas_calc['lucro_unitario'], 2, ',', '.'); ?></strong>
                        </div>
                        <div class="metric-box destaque-verde">
                            <span>Margem de Lucro</span>
                            <strong id="out-margem"><?php echo number_format($metricas_calc['margem_lucro'], 1, ',', '.'); ?>%</strong>
                        </div>
                    </div>

                    <div style="background: #ffffff; padding: 12px 14px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.85rem; color: #475569; margin-bottom: 14px;">
                        🎯 <strong>Ponto de Equilíbrio (Break-Even):</strong> Você precisa vender apenas <strong id="out-equilibrio" style="color: #0f172a;"><?php echo (int)$ponto_equilibrio; ?> unidades</strong> para pagar 100% dos seus custos de produção. As demais unidades são lucro puro!
                    </div>

                    <!-- Regra de Ouro do Reinvestimento (50% / 50%) -->
                    <div class="reinvest-box">
                        <h4>🌱 Regra de Ouro do Reinvestimento</h4>
                        <p style="font-size: 0.82rem; color: #64748b; line-height: 1.4;">
                            Não gaste todo o seu lucro! A divisão recomendada para o microempreendedor escolar crescer com segurança:
                        </p>
                        <div class="reinvest-pills">
                            <div class="reinvest-pill-item">
                                <span style="color: #2563eb; font-weight: 700;">🔄 50% Capital de Giro</span>
                                <strong id="out-reinvest-giro">R$ <?php echo number_format($metricas_calc['reinvestimento_negocio'], 2, ',', '.'); ?> /un</strong>
                                <span style="color: #64748b; font-size: 0.74rem;">Recompra de ingredientes futuros</span>
                            </div>
                            <div class="reinvest-pill-item">
                                <span style="color: #16a34a; font-weight: 700;">🎯 50% Meta no PoupApp</span>
                                <strong id="out-reinvest-meta">R$ <?php echo number_format($metricas_calc['reinvestimento_meta'], 2, ',', '.'); ?> /un</strong>
                                <span style="color: #64748b; font-size: 0.74rem;">Lucro limpo para seus sonhos</span>
                            </div>
                        </div>

                        <div style="margin-top: 14px; text-align: right;">
                            <a href="metas.php" style="font-size: 0.82rem; font-weight: 700; color: #16a34a; text-decoration: none;">
                                Guardar lucro em Minhas Metas →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seção 2: Vitrine Escolar de Mini-Negócios (RF-02) -->
        <section id="vitrine" style="margin-bottom: 35px;">
            <div class="vitrine-header">
                <div>
                    <h2 style="font-size: 1.45rem; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                        🛍️ Vitrine Escolar: Produtos dos Estudantes
                    </h2>
                    <p style="font-size: 0.88rem; color: #64748b;">
                        Apoie os empreendimentos dos seus colegas de classe durante os intervalos e projetos extracurriculares.
                    </p>
                </div>

                <!-- Filtros por Categoria -->
                <div class="filtros-categoria">
                    <a href="negocios.php?cat=todas#vitrine" class="filtro-pill <?php echo ($categoria_filtro === 'todas') ? 'active' : ''; ?>">Todos</a>
                    <a href="negocios.php?cat=Doces & Bolos#vitrine" class="filtro-pill <?php echo ($categoria_filtro === 'Doces & Bolos') ? 'active' : ''; ?>">🍫 Doces</a>
                    <a href="negocios.php?cat=Salgados#vitrine" class="filtro-pill <?php echo ($categoria_filtro === 'Salgados') ? 'active' : ''; ?>">🥟 Salgados</a>
                    <a href="negocios.php?cat=Formatura & Rifas#vitrine" class="filtro-pill <?php echo ($categoria_filtro === 'Formatura & Rifas') ? 'active' : ''; ?>">🎓 Formatura</a>
                    <a href="negocios.php?cat=Artesanatos & Itens#vitrine" class="filtro-pill <?php echo ($categoria_filtro === 'Artesanatos & Itens') ? 'active' : ''; ?>">🎨 Artesanatos</a>
                </div>
            </div>

            <!-- Grid de Produtos -->
            <div class="vitrine-grid">
                <?php if (empty($produtos)): ?>
                    <div style="grid-column: 1 / -1; background: #ffffff; padding: 36px; border-radius: 12px; text-align: center; border: 1px dashed #cbd5e1;">
                        <span style="font-size: 2rem;">🛍️</span>
                        <h3 style="color: #334155; margin-top: 8px;">Nenhum produto cadastrado nesta categoria</h3>
                        <p style="color: #64748b; font-size: 0.88rem; margin-top: 4px;">Seja o primeiro a anunciar seu projeto nesta categoria!</p>
                        <a href="#anunciar" class="negocios-tab-btn active" style="display: inline-block; margin-top: 14px;">Anunciar Agora</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($produtos as $p): ?>
                        <?php 
                            $info_lucro = calcular_lucro_negocio($p['custo_unitario'], $p['preco_venda']);
                        ?>
                        <article class="produto-card">
                            <div>
                                <div class="produto-topo">
                                    <span class="produto-cat-badge"><?php echo htmlspecialchars($p['categoria']); ?></span>
                                    <span class="produto-preco-tag">R$ <?php echo number_format($p['preco_venda'], 2, ',', '.'); ?></span>
                                </div>
                                <h3 class="produto-titulo"><?php echo htmlspecialchars($p['titulo']); ?></h3>
                                <div class="produto-autor">
                                    <span>👤</span>
                                    <span><?php echo htmlspecialchars($p['aluno_nome']); ?> • <strong><?php echo htmlspecialchars($p['turma']); ?></strong></span>
                                </div>
                                <p class="produto-desc"><?php echo nl2br(htmlspecialchars($p['descricao'])); ?></p>
                            </div>

                            <div>
                                <div class="produto-didatico-info">
                                    <strong>Micro-Precificação Didática:</strong><br>
                                    Custo estimado: R$ <?php echo number_format($p['custo_unitario'], 2, ',', '.'); ?> • Margem: <strong style="color: #16a34a;"><?php echo $info_lucro['margem_lucro']; ?>%</strong>
                                </div>

                                <button type="button" class="btn-contato-produto" onclick="abrirContato('<?php echo htmlspecialchars(addslashes($p['titulo'])); ?>', '<?php echo htmlspecialchars(addslashes($p['contato'])); ?>')">
                                    💬 Como Comprar / Reservar
                                </button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <!-- Seção 3: Formulário de Cadastro do Próprio Negócio (RF-04) -->
        <section id="anunciar" class="form-cadastro-box">
            <div style="margin-bottom: 22px;">
                <span style="font-size: 0.8rem; font-weight: 700; color: #16a34a; text-transform: uppercase; letter-spacing: 0.05em;">Laboratório Prático</span>
                <h2 style="font-size: 1.4rem; font-weight: 800; color: #0f172a; margin-top: 2px;">
                    ➕ Anunciar Meu Produto ou Serviço
                </h2>
                <p style="font-size: 0.88rem; color: #64748b; margin-top: 4px;">
                    Compartilhe seu projeto com a escola. Ao cadastrar, você ganha <strong>+25 XP</strong> pelo seu protagonismo empreendedor!
                </p>
            </div>

            <form method="POST" action="negocios.php">
                <input type="hidden" name="acao" value="cadastrar_produto">

                <div class="form-row form-row-2">
                    <div class="calc-input-group">
                        <label for="titulo">Nome do Produto ou Serviço *</label>
                        <input type="text" id="titulo" name="titulo" placeholder="Ex: Palha Italiana Artesanal" required>
                    </div>

                    <div class="calc-input-group">
                        <label for="categoria">Categoria *</label>
                        <select id="categoria" name="categoria" required>
                            <option value="Doces & Bolos">🍫 Doces & Bolos</option>
                            <option value="Salgados">🥟 Salgados & Lanches</option>
                            <option value="Artesanatos & Itens">🎨 Artesanatos & Acessórios</option>
                            <option value="Formatura & Rifas">🎓 Formatura & Rifas da Turma</option>
                            <option value="Serviços & Freelances">🛠️ Serviços & Freelances (Design, Aulas, etc.)</option>
                            <option value="Outros">📦 Outros Projetos</option>
                        </select>
                    </div>
                </div>

                <div class="form-row form-row-3">
                    <div class="calc-input-group">
                        <label for="custo_unitario">Custo Unitário Estimado (R$)</label>
                        <input type="number" step="0.10" min="0" id="custo_unitario" name="custo_unitario" placeholder="Ex: 1.50" value="0.00">
                        <div class="help-text">Gasto por unidade produzida</div>
                    </div>

                    <div class="calc-input-group">
                        <label for="preco_venda">Preço de Venda Pretendido (R$) *</label>
                        <input type="number" step="0.25" min="0.50" id="preco_venda" name="preco_venda" placeholder="Ex: 4.00" required>
                        <div class="help-text">Valor cobrado do cliente</div>
                    </div>

                    <div class="calc-input-group">
                        <label for="turma">Sua Turma / Série *</label>
                        <input type="text" id="turma" name="turma" placeholder="Ex: 3º Ano A, 2º B" required>
                    </div>
                </div>

                <div class="calc-input-group">
                    <label for="contato">Contato ou Local de Retirada no Intervalo *</label>
                    <input type="text" id="contato" name="contato" placeholder="Ex: WhatsApp (11) 98765-4321 ou Bancada do pátio no recreio" required>
                    <div class="help-text">Como os colegas podem falar com você para encomendar ou retirar</div>
                </div>

                <div class="calc-input-group">
                    <label for="descricao">Descrição dos Ingredientes / Detalhes</label>
                    <textarea id="descricao" name="descricao" rows="3" style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.92rem; font-family: inherit; outline: none;" placeholder="Ex: Feita com chocolate 50% cacau e biscoito amanteigado. Entregue em embalagem individual higiênica."></textarea>
                </div>

                <div style="margin-top: 18px;">
                    <button type="submit" class="btn-submit-negocio">
                        🚀 Publicar Produto na Vitrine (+25 XP)
                    </button>
                </div>
            </form>
        </section>
    </div>

    <!-- Script Interativo para Recálculo em Tempo Real da Calculadora e Modal de Contato -->
    <script>
    function recalcularTempoReal() {
        var custoLote = parseFloat(document.getElementById('calc_custo_lote').value) || 0;
        var qtdLote = parseInt(document.getElementById('calc_qtd_lote').value) || 1;
        if (qtdLote <= 0) qtdLote = 1;

        var precoVenda = parseFloat(document.getElementById('calc_preco_venda').value) || 0;
        var custoUnit = custoLote / qtdLote;
        var lucroUnit = Math.max(0, precoVenda - custoUnit);
        var margemLucro = precoVenda > 0 ? ((lucroUnit / precoVenda) * 100) : 0;
        var equilibrio = precoVenda > 0 ? Math.ceil(custoLote / precoVenda) : 0;

        var reinvestGiro = lucroUnit * 0.50;
        var reinvestMeta = lucroUnit * 0.50;

        document.getElementById('out-custo-unit').innerText = 'R$ ' + custoUnit.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('out-lucro-unit').innerText = 'R$ ' + lucroUnit.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('out-margem').innerText = margemLucro.toLocaleString('pt-BR', {minimumFractionDigits: 1, maximumFractionDigits: 1}) + '%';
        document.getElementById('out-equilibrio').innerText = equilibrio + ' unidades';
        document.getElementById('out-reinvest-giro').innerText = 'R$ ' + reinvestGiro.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' /un';
        document.getElementById('out-reinvest-meta').innerText = 'R$ ' + reinvestMeta.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' /un';
    }

    function abrirContato(titulo, contato) {
        alert('📦 Produto: ' + titulo + '\n\n📍 Contato / Onde encontrar:\n' + contato + '\n\n(Apoie o empreendedorismo da sua turma!)');
    }
    </script>
</body>
</html>
