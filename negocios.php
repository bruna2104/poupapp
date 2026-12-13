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

// Valores padrão do formulário para repopular em caso de erro de validação
$form_valores = [
    'titulo' => '',
    'categoria' => 'Doces & Bolos',
    'custo_unitario' => '0.00',
    'preco_venda' => '',
    'turma' => '',
    'contato' => '',
    'descricao' => ''
];

// Processa cadastro de novo produto
if (($_SERVER["REQUEST_METHOD"] ?? '') === "POST" && isset($_POST['acao']) && $_POST['acao'] === 'cadastrar_produto') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = trim($_POST['categoria'] ?? 'Outros');
    $turma = trim($_POST['turma'] ?? '');
    $contato = trim($_POST['contato'] ?? '');
    $custo_unitario = floatval($_POST['custo_unitario'] ?? 0);
    $preco_venda = floatval($_POST['preco_venda'] ?? 0);

    $form_valores = [
        'titulo' => $titulo,
        'categoria' => $categoria,
        'custo_unitario' => number_format(max(0, $custo_unitario), 2, '.', ''),
        'preco_venda' => $preco_venda > 0 ? number_format($preco_venda, 2, '.', '') : '',
        'turma' => $turma,
        'contato' => $contato,
        'descricao' => $descricao
    ];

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

                // Concede +25 XP caso usuário esteja logado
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

        $msg_sucesso = "Produto \"$titulo\" publicado na Vitrine Escolar! (+25 XP pelo protagonismo empreendedor)";
        $form_valores = [
            'titulo' => '',
            'categoria' => 'Doces & Bolos',
            'custo_unitario' => '0.00',
            'preco_venda' => '',
            'turma' => '',
            'contato' => '',
            'descricao' => ''
        ];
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

// Se não houver produtos no banco, usa a sessão; caso contrário, mescla os exemplos didáticos
if (empty($produtos)) {
    $produtos = $_SESSION['guest_produtos'];
} else {
    foreach ($_SESSION['guest_produtos'] as $demo) {
        $produtos[] = $demo;
    }
}

$total_projetos = count($produtos);
$abrir_gaveta_inicial = !empty($msg_erro);

// Parâmetros iniciais da Calculadora de Lucro (renderização inicial consistente)
$calc_custo_lote = isset($_GET['calc_custo_lote']) ? floatval($_GET['calc_custo_lote']) : 35.00;
$calc_qtd_lote = isset($_GET['calc_qtd_lote']) ? intval($_GET['calc_qtd_lote']) : 25;
if ($calc_qtd_lote <= 0) $calc_qtd_lote = 1;
if ($calc_custo_lote < 0) $calc_custo_lote = 0.0;

$calc_custo_unitario = $calc_custo_lote / $calc_qtd_lote;
$calc_preco_venda = isset($_GET['calc_preco_venda']) ? floatval($_GET['calc_preco_venda']) : 3.50;
if ($calc_preco_venda <= 0) $calc_preco_venda = 3.50;

$metricas_calc = calcular_lucro_negocio($calc_custo_unitario, $calc_preco_venda);
$ponto_equilibrio = ($calc_preco_venda > 0) ? ceil($calc_custo_lote / $calc_preco_venda) : 0;

$categorias_filtro = [
    'todas' => 'Todos',
    'Doces & Bolos' => 'Doces & Bolos',
    'Salgados' => 'Salgados',
    'Formatura & Rifas' => 'Formatura & Rifas',
    'Artesanatos & Itens' => 'Artesanatos & Itens',
    'Serviços & Freelances' => 'Serviços & Freelances',
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitrine Empreendedora - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ========================================================
           DESIGN SYSTEM MINIMALISTA: MARKETPLACE & FINTECH CLEAN
           ======================================================== */
        .alert-toast {
            padding: 13px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-toast-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-toast-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* RF-01: Cabeçalho Enxuto #0f172a / #1e293b */
        .negocios-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 18px;
            padding: 24px 28px;
            color: #ffffff;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.14);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .negocios-hero-left {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .negocios-context {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
        }

        .negocios-hero h2 {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #f8fafc;
            margin: 0;
            line-height: 1.2;
        }

        .negocios-counter {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #cbd5e1;
            margin-top: 2px;
        }

        .negocios-counter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.22);
        }

        .btn-anunciar-hero {
            background: #22c55e;
            color: #0f172a;
            border: none;
            padding: 11px 20px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(34, 197, 94, 0.26);
            white-space: nowrap;
        }

        .btn-anunciar-hero:hover {
            background: #16a34a;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* RF-01: Pill Switcher Real */
        .pill-switcher-wrap {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 24px;
        }

        .pill-switcher {
            display: inline-flex;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            padding: 4px;
            gap: 4px;
            width: 100%;
            max-width: 440px;
        }

        .pill-tab-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        .pill-tab-btn:hover:not(.active) {
            color: #0f172a;
            background: rgba(255, 255, 255, 0.65);
        }

        .pill-tab-btn.active {
            background: #0f172a;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
            animation: fadeInTab 0.22s ease-out;
        }

        @keyframes fadeInTab {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* RF-05: Gaveta de Cadastro Oculta por Padrão */
        .drawer-cadastro {
            display: none;
            background: #ffffff;
            border-radius: 16px;
            padding: 26px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            margin-bottom: 26px;
        }

        .drawer-cadastro.open {
            display: block;
            animation: fadeInTab 0.22s ease-out;
        }

        .drawer-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .drawer-header h3 {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 4px 0;
        }

        .drawer-header p {
            font-size: 0.85rem;
            color: #64748b;
            margin: 0;
        }

        .btn-fechar-drawer {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #475569;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-fechar-drawer:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }

        @media (min-width: 640px) {
            .form-row-2 { grid-template-columns: 1fr 1fr; }
            .form-row-3 { grid-template-columns: 1fr 1fr 1fr; }
        }

        .field-group {
            margin-bottom: 14px;
        }

        .field-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .field-group input,
        .field-group select,
        .field-group textarea {
            width: 100%;
            padding: 10px 13px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 0.92rem;
            font-weight: 500;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            font-family: inherit;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .field-group input:focus,
        .field-group select:focus,
        .field-group textarea:focus {
            border-color: #0f172a;
            background: #ffffff;
        }

        .field-help {
            font-size: 0.76rem;
            color: #64748b;
            margin-top: 4px;
        }

        .drawer-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            margin-top: 8px;
            flex-wrap: wrap;
        }

        .btn-submit-negocio {
            background: #0f172a;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 11px 22px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit-negocio:hover {
            background: #1e293b;
        }

        /* RF-02: Vitrine Escolar Clean & Filtros Instantâneos */
        .filtros-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .filtros-categoria {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filtro-pill {
            padding: 7px 14px;
            border-radius: 9999px;
            font-size: 0.82rem;
            font-weight: 600;
            background: #ffffff;
            color: #475569;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .filtro-pill:hover {
            border-color: #94a3b8;
            color: #0f172a;
        }

        .filtro-pill.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        .vitrine-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 18px;
            margin-bottom: 32px;
        }

        .produto-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .produto-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
        }

        .produto-card.hidden-by-filter {
            display: none;
        }

        .produto-topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .produto-cat-badge {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #475569;
            letter-spacing: 0.02em;
        }

        .produto-preco-tag {
            font-size: 1.2rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .produto-titulo {
            font-size: 1.04rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
            line-height: 1.35;
        }

        .produto-autor {
            font-size: 0.81rem;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .produto-desc {
            font-size: 0.87rem;
            color: #475569;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .produto-footer {
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .produto-meta-linha {
            font-size: 0.78rem;
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .produto-meta-linha strong {
            color: #16a34a;
            font-weight: 700;
        }

        .btn-contato-produto {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            background: #f8fafc;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            padding: 9px 14px;
            border-radius: 10px;
            font-size: 0.86rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .btn-contato-produto:hover {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        /* Estado vazio elegante */
        .empty-state {
            grid-column: 1 / -1;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 42px 24px;
            text-align: center;
            display: none;
        }

        .empty-state.visible {
            display: block;
        }

        .empty-state-icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .empty-state h3 {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .empty-state p {
            font-size: 0.88rem;
            color: #64748b;
            margin-bottom: 16px;
        }

        .empty-state-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-outline-clean {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .btn-outline-clean:hover {
            background: #f1f5f9;
        }

        /* RF-04: Calculadora de Lucro */
        .calc-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 26px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
            margin-bottom: 32px;
        }

        .calc-header {
            margin-bottom: 22px;
        }

        .calc-header h3 {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .calc-header p {
            font-size: 0.88rem;
            color: #64748b;
            margin: 0;
        }

        .calc-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }

        @media (min-width: 860px) {
            .calc-grid {
                grid-template-columns: 1fr 1.25fr;
            }
        }

        .calc-result-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
        }

        .metric-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(125px, 1fr));
            gap: 10px;
            margin-bottom: 14px;
        }

        .metric-box {
            background: #ffffff;
            border-radius: 10px;
            padding: 13px 10px;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .metric-box span {
            display: block;
            font-size: 0.72rem;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 4px;
        }

        .metric-box strong {
            font-size: 1.2rem;
            color: #0f172a;
            font-weight: 800;
        }

        .metric-box.destaque-azul strong { color: #2563eb; }
        .metric-box.destaque-verde strong { color: #16a34a; }

        .breakeven-box {
            background: #ffffff;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 14px;
        }

        .reinvest-box {
            background: #ffffff;
            border-radius: 12px;
            padding: 16px;
            border: 1px solid #e2e8f0;
        }

        .reinvest-box h4 {
            font-size: 0.92rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 6px 0;
        }

        .reinvest-sub {
            font-size: 0.8rem;
            color: #64748b;
            margin: 0 0 12px 0;
        }

        .split-bar {
            display: flex;
            width: 100%;
            height: 10px;
            border-radius: 9999px;
            overflow: hidden;
            background: #e2e8f0;
            margin-bottom: 12px;
        }

        .split-bar-giro {
            width: 50%;
            background: #3b82f6;
            transition: width 0.25s ease;
        }

        .split-bar-meta {
            width: 50%;
            background: #22c55e;
            transition: width 0.25s ease;
        }

        .reinvest-pills {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .reinvest-pill-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.8rem;
        }

        .reinvest-pill-item strong {
            display: block;
            font-size: 1rem;
            color: #0f172a;
            margin: 2px 0;
        }

        .calc-bridge-row {
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-ponte-anunciar {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.18s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-ponte-anunciar:hover {
            background: #1e293b;
        }

        /* RF-03: Modal Minimalista de Contato */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.58);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 2000;
        }

        .modal-overlay.open {
            display: flex;
            animation: fadeInTab 0.18s ease-out;
        }

        .modal-dialog {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            border-radius: 18px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.24);
            position: relative;
        }

        .modal-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 14px;
        }

        .modal-close-btn {
            background: #f1f5f9;
            border: none;
            color: #475569;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .modal-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
            margin: 6px 0 4px 0;
            line-height: 1.3;
        }

        .modal-meta {
            font-size: 0.84rem;
            color: #64748b;
            margin-bottom: 14px;
        }

        .modal-desc {
            font-size: 0.87rem;
            color: #475569;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .modal-contato-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 14px;
        }

        .modal-contato-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 4px;
        }

        .modal-contato-valor {
            font-size: 0.94rem;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }

        .modal-footer-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .modal-preco-destaque {
            font-size: 1.25rem;
            font-weight: 800;
            color: #16a34a;
        }

        @media (max-width: 540px) {
            .negocios-hero {
                padding: 20px;
            }
            .reinvest-pills {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include 'header.php'; ?>

        <?php if (!empty($msg_sucesso)): ?>
            <div class="alert-toast alert-toast-success" role="status">
                <span>✔</span>
                <span><?php echo htmlspecialchars($msg_sucesso, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($msg_erro)): ?>
            <div class="alert-toast alert-toast-danger" role="alert">
                <span>⚠</span>
                <span><?php echo htmlspecialchars($msg_erro, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        <?php endif; ?>

        <!-- RF-01: Cabeçalho Enxuto #0f172a / #1e293b -->
        <section class="negocios-hero">
            <div class="negocios-hero-left">
                <span class="negocios-context">Empreendedorismo Jovem • BNCC</span>
                <h2>Vitrine Empreendedora</h2>
                <div class="negocios-counter">
                    <span class="negocios-counter-dot" aria-hidden="true"></span>
                    <span><strong><?php echo $total_projetos; ?></strong> <?php echo $total_projetos === 1 ? 'projeto ativo na escola' : 'projetos ativos na escola'; ?></span>
                </div>
            </div>

            <button type="button" class="btn-anunciar-hero" id="btn-toggle-gaveta" aria-expanded="<?php echo $abrir_gaveta_inicial ? 'true' : 'false'; ?>" aria-controls="gaveta-anuncio">
                + Anunciar produto
            </button>
        </section>

        <!-- RF-05: Gaveta de Cadastro Oculta por Padrão -->
        <section id="gaveta-anuncio" class="drawer-cadastro<?php echo $abrir_gaveta_inicial ? ' open' : ''; ?>" aria-label="Formulário de anúncio de produto">
            <div class="drawer-header">
                <div>
                    <h3>Anunciar Produto ou Serviço</h3>
                    <p>Compartilhe seu projeto com a comunidade escolar e ganhe <strong>+25 XP</strong>.</p>
                </div>
                <button type="button" class="btn-fechar-drawer" id="btn-fechar-gaveta">Fechar ✕</button>
            </div>

            <form method="POST" action="negocios.php">
                <input type="hidden" name="acao" value="cadastrar_produto">

                <div class="form-row form-row-2">
                    <div class="field-group">
                        <label for="titulo">Nome do Produto ou Serviço *</label>
                        <input type="text" id="titulo" name="titulo" placeholder="Ex: Palha Italiana Artesanal" value="<?php echo htmlspecialchars($form_valores['titulo'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="field-group">
                        <label for="categoria">Categoria *</label>
                        <select id="categoria" name="categoria" required>
                            <?php
                            $opcoes_cat = [
                                'Doces & Bolos' => '🍫 Doces & Bolos',
                                'Salgados' => '🥟 Salgados & Lanches',
                                'Formatura & Rifas' => '🎓 Formatura & Rifas',
                                'Artesanatos & Itens' => '🎨 Artesanatos & Itens',
                                'Serviços & Freelances' => '🛠️ Serviços & Freelances',
                                'Outros' => '📦 Outros Projetos'
                            ];
                            foreach ($opcoes_cat as $val => $rotulo):
                            ?>
                                <option value="<?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($form_valores['categoria'] === $val) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($rotulo, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row form-row-3">
                    <div class="field-group">
                        <label for="custo_unitario">Custo Unitário (R$)</label>
                        <input type="number" step="0.01" min="0" id="custo_unitario" name="custo_unitario" placeholder="Ex: 1.50" value="<?php echo htmlspecialchars($form_valores['custo_unitario'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="field-help">Gasto estimado por unidade</div>
                    </div>

                    <div class="field-group">
                        <label for="preco_venda">Preço de Venda (R$) *</label>
                        <input type="number" step="0.01" min="0.10" id="preco_venda" name="preco_venda" placeholder="Ex: 4.00" value="<?php echo htmlspecialchars($form_valores['preco_venda'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        <div class="field-help">Valor cobrado na venda</div>
                    </div>

                    <div class="field-group">
                        <label for="turma">Sua Turma / Série *</label>
                        <input type="text" id="turma" name="turma" placeholder="Ex: 3º Ano A" value="<?php echo htmlspecialchars($form_valores['turma'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                </div>

                <div class="field-group">
                    <label for="contato">Contato ou Local de Retirada no Intervalo *</label>
                    <input type="text" id="contato" name="contato" placeholder="Ex: WhatsApp (11) 98765-4321 ou Pátio central no recreio" value="<?php echo htmlspecialchars($form_valores['contato'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="field-group">
                    <label for="descricao">Descrição Breve</label>
                    <textarea id="descricao" name="descricao" rows="2" placeholder="Ingredientes, variações ou detalhes da entrega."><?php echo htmlspecialchars($form_valores['descricao'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="drawer-actions">
                    <button type="button" class="btn-outline-clean" id="btn-cancelar-gaveta">Cancelar</button>
                    <button type="submit" class="btn-submit-negocio">Publicar na Vitrine (+25 XP)</button>
                </div>
            </form>
        </section>

        <!-- RF-01: Pill Switcher Real entre Abas -->
        <div class="pill-switcher-wrap">
            <div class="pill-switcher" role="tablist" aria-label="Visualizações da Vitrine Empreendedora">
                <button type="button" class="pill-tab-btn active" role="tab" id="tab-btn-vitrine" aria-selected="true" aria-controls="panel-vitrine" data-tab="vitrine">
                    🛍️ Vitrine Escolar
                </button>
                <button type="button" class="pill-tab-btn" role="tab" id="tab-btn-calculadora" aria-selected="false" aria-controls="panel-calculadora" data-tab="calculadora">
                    🧮 Calculadora de Lucro
                </button>
            </div>
        </div>

        <!-- RF-02: Aba 1 — Vitrine Escolar -->
        <section id="panel-vitrine" class="tab-panel active" role="tabpanel" aria-labelledby="tab-btn-vitrine">
            <div class="filtros-bar">
                <div class="filtros-categoria" role="group" aria-label="Filtrar por categoria">
                    <?php foreach ($categorias_filtro as $chave => $label): ?>
                        <button type="button" class="filtro-pill <?php echo $chave === 'todas' ? 'active' : ''; ?>" data-filter="<?php echo htmlspecialchars($chave, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="vitrine-grid" id="vitrine-grid">
                <?php foreach ($produtos as $p): ?>
                    <?php $info_lucro = calcular_lucro_negocio((float)$p['custo_unitario'], (float)$p['preco_venda']); ?>
                    <article class="produto-card" data-categoria="<?php echo htmlspecialchars($p['categoria'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div>
                            <div class="produto-topo">
                                <span class="produto-cat-badge"><?php echo htmlspecialchars($p['categoria'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="produto-preco-tag">R$ <?php echo number_format((float)$p['preco_venda'], 2, ',', '.'); ?></span>
                            </div>

                            <h3 class="produto-titulo"><?php echo htmlspecialchars($p['titulo'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <div class="produto-autor">
                                <?php echo htmlspecialchars($p['aluno_nome'], ENT_QUOTES, 'UTF-8'); ?> • <strong><?php echo htmlspecialchars($p['turma'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                            <p class="produto-desc"><?php echo nl2br(htmlspecialchars($p['descricao'], ENT_QUOTES, 'UTF-8')); ?></p>
                        </div>

                        <div class="produto-footer">
                            <div class="produto-meta-linha">
                                <span>Custo R$ <?php echo number_format((float)$p['custo_unitario'], 2, ',', '.'); ?></span>
                                <span aria-hidden="true">•</span>
                                <span>Margem <strong><?php echo number_format((float)$info_lucro['margem_lucro'], 0, ',', '.'); ?>%</strong></span>
                            </div>

                            <button
                                type="button"
                                class="btn-contato-produto"
                                data-titulo="<?php echo htmlspecialchars($p['titulo'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-categoria="<?php echo htmlspecialchars($p['categoria'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-autor="<?php echo htmlspecialchars($p['aluno_nome'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-turma="<?php echo htmlspecialchars($p['turma'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-preco="<?php echo number_format((float)$p['preco_venda'], 2, ',', '.'); ?>"
                                data-contato="<?php echo htmlspecialchars($p['contato'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-descricao="<?php echo htmlspecialchars($p['descricao'], ENT_QUOTES, 'UTF-8'); ?>"
                                onclick="abrirModalContato(this)">
                                Ver contato
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>

                <!-- Estado vazio elegante para categoria sem itens -->
                <div class="empty-state<?php echo empty($produtos) ? ' visible' : ''; ?>" id="vitrine-empty-state">
                    <div class="empty-state-icon">🛍️</div>
                    <h3>Nenhum produto encontrado nesta categoria</h3>
                    <p>Explore outras categorias da escola ou seja o primeiro a anunciar por aqui.</p>
                    <div class="empty-state-actions">
                        <button type="button" class="btn-outline-clean" onclick="filtrarCategoria('todas')">Ver todos os produtos</button>
                        <button type="button" class="btn-ponte-anunciar" onclick="abrirGavetaProduto(true)">+ Anunciar produto</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- RF-04: Aba 2 — Calculadora de Lucro -->
        <section id="panel-calculadora" class="tab-panel" role="tabpanel" aria-labelledby="tab-btn-calculadora">
            <div class="calc-card">
                <div class="calc-header">
                    <h3>Calculadora de Lucro &amp; Precificação</h3>
                    <p>Simule seus custos, descubra a margem real e separe automaticamente o capital de giro do seu lucro.</p>
                </div>

                <div class="calc-grid">
                    <div>
                        <div class="field-group">
                            <label for="calc_custo_lote">Custo Total do Lote (R$)</label>
                            <input type="number" step="0.50" min="0" id="calc_custo_lote" value="<?php echo number_format($calc_custo_lote, 2, '.', ''); ?>" oninput="recalcularTempoReal()">
                            <div class="field-help">Ex.: ingredientes, embalagens e insumos de uma receita.</div>
                        </div>

                        <div class="field-group">
                            <label for="calc_qtd_lote">Quantidade Produzida (unidades)</label>
                            <input type="number" step="1" min="1" id="calc_qtd_lote" value="<?php echo (int)$calc_qtd_lote; ?>" oninput="recalcularTempoReal()">
                            <div class="field-help">Quantas unidades o lote rende ao todo.</div>
                        </div>

                        <div class="field-group">
                            <label for="calc_preco_venda">Preço de Venda Unitário (R$)</label>
                            <input type="number" step="0.10" min="0.10" id="calc_preco_venda" value="<?php echo number_format($calc_preco_venda, 2, '.', ''); ?>" oninput="recalcularTempoReal()">
                            <div class="field-help">Valor cobrado por cada unidade vendida.</div>
                        </div>
                    </div>

                    <div class="calc-result-panel">
                        <div class="metric-cards-grid">
                            <div class="metric-box">
                                <span>Custo Unitário</span>
                                <strong id="out-custo-unit">R$ <?php echo number_format($metricas_calc['custo_unitario'], 2, ',', '.'); ?></strong>
                            </div>
                            <div class="metric-box destaque-azul">
                                <span>Lucro Unitário</span>
                                <strong id="out-lucro-unit">R$ <?php echo number_format($metricas_calc['lucro_unitario'], 2, ',', '.'); ?></strong>
                            </div>
                            <div class="metric-box destaque-verde">
                                <span>Margem</span>
                                <strong id="out-margem"><?php echo number_format($metricas_calc['margem_lucro'], 1, ',', '.'); ?>%</strong>
                            </div>
                        </div>

                        <div class="breakeven-box">
                            🎯 <strong>Ponto de Equilíbrio:</strong> venda <strong id="out-equilibrio" style="color: #0f172a;"><?php echo (int)$ponto_equilibrio; ?> unidades</strong> para recuperar o custo total do lote.
                        </div>

                        <div class="reinvest-box">
                            <h4>Regra 50/50 de Reinvestimento</h4>
                            <p class="reinvest-sub">Divisão recomendada do lucro líquido por unidade vendida:</p>

                            <div class="split-bar" aria-label="Proporção 50% Capital de Giro e 50% Meta no PoupApp">
                                <div class="split-bar-giro" id="bar-giro"></div>
                                <div class="split-bar-meta" id="bar-meta"></div>
                            </div>

                            <div class="reinvest-pills">
                                <div class="reinvest-pill-item">
                                    <span style="color: #2563eb; font-weight: 700;">50% Capital de Giro</span>
                                    <strong id="out-reinvest-giro">R$ <?php echo number_format($metricas_calc['reinvestimento_negocio'], 2, ',', '.'); ?> /un</strong>
                                    <span style="color: #64748b;">Reposição de materiais</span>
                                </div>
                                <div class="reinvest-pill-item">
                                    <span style="color: #16a34a; font-weight: 700;">50% Meta no PoupApp</span>
                                    <strong id="out-reinvest-meta">R$ <?php echo number_format($metricas_calc['reinvestimento_meta'], 2, ',', '.'); ?> /un</strong>
                                    <span style="color: #64748b;">Reserva para seus objetivos</span>
                                </div>
                            </div>
                        </div>

                        <div class="calc-bridge-row">
                            <a href="metas.php" style="font-size: 0.83rem; font-weight: 700; color: #16a34a; text-decoration: none;">
                                Guardar lucro em Minhas Metas →
                            </a>
                            <button type="button" class="btn-ponte-anunciar" onclick="anunciarComValoresCalculadora()">
                                Anunciar com esses valores →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- RF-03: Modal Minimalista de Contato -->
    <div id="modal-contato" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-contato-titulo" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-top">
                <span class="produto-cat-badge" id="modal-contato-categoria">Categoria</span>
                <button type="button" class="modal-close-btn" id="modal-close-btn" aria-label="Fechar modal">✕</button>
            </div>

            <h3 class="modal-title" id="modal-contato-titulo">Produto</h3>
            <div class="modal-meta" id="modal-contato-autor">Autor • Turma</div>
            <p class="modal-desc" id="modal-contato-desc"></p>

            <div class="modal-contato-box">
                <span class="modal-contato-label">Contato &amp; Retirada no Intervalo</span>
                <div class="modal-contato-valor" id="modal-contato-info"></div>
            </div>

            <div class="modal-footer-row">
                <div>
                    <span style="display: block; font-size: 0.72rem; color: #64748b; font-weight: 600;">Preço unitário</span>
                    <span class="modal-preco-destaque" id="modal-contato-preco">R$ 0,00</span>
                </div>
                <button type="button" class="btn-outline-clean" id="modal-footer-close">Fechar</button>
            </div>
        </div>
    </div>

    <script>
    (function() {
        var tabBtns = document.querySelectorAll('.pill-tab-btn');
        var tabPanels = document.querySelectorAll('.tab-panel');
        var gaveta = document.getElementById('gaveta-anuncio');
        var btnToggleGaveta = document.getElementById('btn-toggle-gaveta');
        var btnFecharGaveta = document.getElementById('btn-fechar-gaveta');
        var btnCancelarGaveta = document.getElementById('btn-cancelar-gaveta');

        function alternarAba(tabId) {
            tabBtns.forEach(function(btn) {
                var ativo = btn.getAttribute('data-tab') === tabId;
                btn.classList.toggle('active', ativo);
                btn.setAttribute('aria-selected', ativo ? 'true' : 'false');
            });

            tabPanels.forEach(function(panel) {
                var ativo = panel.id === ('panel-' + tabId);
                panel.classList.toggle('active', ativo);
            });
        }

        tabBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                alternarAba(btn.getAttribute('data-tab'));
            });
        });

        window.abrirGavetaProduto = function(forcarAbrir) {
            if (!gaveta) return;
            var deveAbrir = forcarAbrir === true ? true : !gaveta.classList.contains('open');
            gaveta.classList.toggle('open', deveAbrir);
            if (btnToggleGaveta) {
                btnToggleGaveta.setAttribute('aria-expanded', deveAbrir ? 'true' : 'false');
            }
            if (deveAbrir) {
                gaveta.scrollIntoView({ behavior: 'smooth', block: 'start' });
                var campoTitulo = document.getElementById('titulo');
                if (campoTitulo) {
                    setTimeout(function() { campoTitulo.focus(); }, 250);
                }
            }
        };

        function fecharGaveta() {
            if (!gaveta) return;
            gaveta.classList.remove('open');
            if (btnToggleGaveta) {
                btnToggleGaveta.setAttribute('aria-expanded', 'false');
            }
        }

        if (btnToggleGaveta) {
            btnToggleGaveta.addEventListener('click', function() {
                window.abrirGavetaProduto();
            });
        }
        if (btnFecharGaveta) btnFecharGaveta.addEventListener('click', fecharGaveta);
        if (btnCancelarGaveta) btnCancelarGaveta.addEventListener('click', fecharGaveta);

        // RF-02: Filtros instantâneos em JS (sem GET/reload)
        var filterPills = document.querySelectorAll('.filtro-pill');
        var cards = document.querySelectorAll('#vitrine-grid .produto-card');
        var emptyState = document.getElementById('vitrine-empty-state');

        window.filtrarCategoria = function(categoria) {
            var visiveis = 0;

            filterPills.forEach(function(pill) {
                pill.classList.toggle('active', pill.getAttribute('data-filter') === categoria);
            });

            cards.forEach(function(card) {
                var catCard = card.getAttribute('data-categoria') || '';
                var mostrar = (categoria === 'todas') || (catCard.toLowerCase() === categoria.toLowerCase());
                card.classList.toggle('hidden-by-filter', !mostrar);
                if (mostrar) visiveis++;
            });

            if (emptyState) {
                emptyState.classList.toggle('visible', visiveis === 0);
            }
        };

        filterPills.forEach(function(pill) {
            pill.addEventListener('click', function() {
                window.filtrarCategoria(pill.getAttribute('data-filter'));
            });
        });

        // RF-03: Modal Minimalista de Contato
        var modal = document.getElementById('modal-contato');
        var modalCloseBtn = document.getElementById('modal-close-btn');
        var modalFooterClose = document.getElementById('modal-footer-close');
        var ultimoFoco = null;

        window.abrirModalContato = function(btn) {
            if (!modal || !btn) return;
            ultimoFoco = btn;

            document.getElementById('modal-contato-categoria').textContent = btn.dataset.categoria || 'Projeto Escolar';
            document.getElementById('modal-contato-titulo').textContent = btn.dataset.titulo || '';
            document.getElementById('modal-contato-autor').textContent = (btn.dataset.autor || '') + ' • ' + (btn.dataset.turma || '');
            var descEl = document.getElementById('modal-contato-desc');
            var descText = btn.dataset.descricao || '';
            descEl.textContent = descText;
            descEl.style.display = descText.trim() ? 'block' : 'none';
            document.getElementById('modal-contato-info').textContent = btn.dataset.contato || '';
            document.getElementById('modal-contato-preco').textContent = 'R$ ' + (btn.dataset.preco || '0,00');

            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            if (modalCloseBtn) modalCloseBtn.focus();
        };

        function fecharModalContato() {
            if (!modal || !modal.classList.contains('open')) return;
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (ultimoFoco && typeof ultimoFoco.focus === 'function') {
                ultimoFoco.focus();
            }
        }

        if (modalCloseBtn) modalCloseBtn.addEventListener('click', fecharModalContato);
        if (modalFooterClose) modalFooterClose.addEventListener('click', fecharModalContato);

        if (modal) {
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    fecharModalContato();
                }
            });
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                fecharModalContato();
            }
        });

        // RF-04: Calculadora em Tempo Real + Ponte para Anúncio
        function formatarBRL(valor) {
            return 'R$ ' + valor.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        window.recalcularTempoReal = function() {
            var custoLote = Math.max(0, parseFloat(document.getElementById('calc_custo_lote').value) || 0);
            var qtdLote = parseInt(document.getElementById('calc_qtd_lote').value, 10) || 1;
            if (qtdLote <= 0) qtdLote = 1;

            var precoVenda = Math.max(0, parseFloat(document.getElementById('calc_preco_venda').value) || 0);
            var custoUnit = custoLote / qtdLote;
            var lucroUnit = Math.max(0, precoVenda - custoUnit);
            var margemLucro = precoVenda > 0 ? ((precoVenda - custoUnit) / precoVenda) * 100 : 0;
            if (margemLucro < 0) margemLucro = 0;

            var equilibrio = precoVenda > 0 ? Math.ceil(custoLote / precoVenda) : 0;
            var reinvestGiro = lucroUnit * 0.50;
            var reinvestMeta = lucroUnit * 0.50;

            document.getElementById('out-custo-unit').textContent = formatarBRL(custoUnit);
            document.getElementById('out-lucro-unit').textContent = formatarBRL(lucroUnit);
            document.getElementById('out-margem').textContent = margemLucro.toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + '%';
            document.getElementById('out-equilibrio').textContent = equilibrio + (equilibrio === 1 ? ' unidade' : ' unidades');
            document.getElementById('out-reinvest-giro').textContent = formatarBRL(reinvestGiro) + ' /un';
            document.getElementById('out-reinvest-meta').textContent = formatarBRL(reinvestMeta) + ' /un';

            var barGiro = document.getElementById('bar-giro');
            var barMeta = document.getElementById('bar-meta');
            if (barGiro && barMeta) {
                var pct = lucroUnit > 0 ? '50%' : '0%';
                barGiro.style.width = pct;
                barMeta.style.width = pct;
            }
        };

        window.anunciarComValoresCalculadora = function() {
            var custoLote = Math.max(0, parseFloat(document.getElementById('calc_custo_lote').value) || 0);
            var qtdLote = parseInt(document.getElementById('calc_qtd_lote').value, 10) || 1;
            if (qtdLote <= 0) qtdLote = 1;

            var precoVenda = Math.max(0, parseFloat(document.getElementById('calc_preco_venda').value) || 0);
            var custoUnit = custoLote / qtdLote;

            var inputCusto = document.getElementById('custo_unitario');
            var inputPreco = document.getElementById('preco_venda');
            if (inputCusto) inputCusto.value = custoUnit.toFixed(2);
            if (inputPreco && precoVenda > 0) inputPreco.value = precoVenda.toFixed(2);

            window.abrirGavetaProduto(true);
        };
    })();
    </script>
</body>
</html>
