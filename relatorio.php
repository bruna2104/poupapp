<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$usuario_atual = get_usuario_logado();
$is_logado = ($usuario_atual !== null);

// Quizzes disponíveis no sistema para referência pedagógica
$quizzes_catalogo = [
    1 => ['titulo' => 'Básico de Poupança', 'perguntas' => 3, 'xp_max' => 20, 'icone' => '🐷'],
    2 => ['titulo' => 'Consumo Consciente', 'perguntas' => 3, 'xp_max' => 25, 'icone' => '🛒'],
    3 => ['titulo' => 'Juros e Investimentos', 'perguntas' => 3, 'xp_max' => 30, 'icone' => '📈'],
    4 => ['titulo' => 'Primeiro Salário & Vida Adulta', 'perguntas' => 3, 'xp_max' => 35, 'icone' => '💼']
];

if ($is_logado) {
    // 1. Dados do Aluno Logado
    $aluno_id = (int)$usuario_atual['id'];
    $data_inicio = date('d/m/Y');
    
    if ($pdo) {
        $stmt_user = $pdo->prepare("SELECT nome, email, xp, criado_em FROM usuarios WHERE id = ?");
        $stmt_user->execute([$aluno_id]);
        $user_db = $stmt_user->fetch();
        if ($user_db) {
            $aluno_nome = $user_db['nome'];
            $aluno_email = $user_db['email'];
            $aluno_xp = (int)$user_db['xp'];
            if (!empty($user_db['criado_em'])) {
                $data_inicio = date('d/m/Y', strtotime($user_db['criado_em']));
            }
        } else {
            $aluno_nome = $usuario_atual['nome'];
            $aluno_email = $usuario_atual['email'];
            $aluno_xp = (int)($usuario_atual['xp'] ?? 0);
        }

        // Metas do banco
        $stmt_m = $pdo->prepare("SELECT * FROM metas WHERE usuario_id = ? ORDER BY id ASC");
        $stmt_m->execute([$aluno_id]);
        $lista_metas = $stmt_m->fetchAll();

        // Histórico de Quizzes do banco
        $stmt_q = $pdo->prepare("SELECT * FROM historico_quiz WHERE usuario_id = ? ORDER BY data_conclusao DESC");
        $stmt_q->execute([$aluno_id]);
        $historico_quizzes_raw = $stmt_q->fetchAll();
    } else {
        $aluno_nome = $usuario_atual['nome'];
        $aluno_email = $usuario_atual['email'];
        $aluno_xp = (int)($usuario_atual['xp'] ?? 0);
        $lista_metas = $_SESSION['guest_metas'] ?? [];
        $historico_quizzes_raw = [];
    }

    $aluno_matricula = "PA-" . str_pad($aluno_id, 5, "0", STR_PAD_LEFT);

    // Formata quizzes do usuário
    $quizzes_realizados = [];
    $quizzes_processados = [];
    foreach ($historico_quizzes_raw as $hq) {
        $qid = (int)$hq['quiz_id'];
        if (!isset($quizzes_processados[$qid]) || $quizzes_processados[$qid]['acertos'] < $hq['acertos']) {
            $nome_quiz = $quizzes_catalogo[$qid]['titulo'] ?? ("Desafio #" . $qid);
            $quizzes_processados[$qid] = [
                'titulo' => $nome_quiz,
                'acertos' => (int)$hq['acertos'],
                'total' => (int)$hq['total_perguntas'],
                'xp' => (int)$hq['xp_ganho'],
                'data' => date('d/m/Y', strtotime($hq['data_conclusao']))
            ];
        }
    }
    $quizzes_realizados = array_values($quizzes_processados);

} else {
    // 2. Modo Convidado / Demonstração com dados ilustrativos completos
    $aluno_nome = "Alexandre da Silva Santos";
    $aluno_email = "alexandre.estudante@escola.edu.br";
    $aluno_matricula = "DEMO-" . date('Y') . "-8842";
    $data_inicio = date('d/m/Y', strtotime('-35 days'));
    $aluno_xp = max(135, (int)($_SESSION['usuario_xp'] ?? 135));

    $lista_metas = !empty($_SESSION['guest_metas']) ? $_SESSION['guest_metas'] : [
        [
            'id' => 1,
            'nome' => 'Material Escolar & Tênis Novo',
            'valor_total' => 350.00,
            'valor_guardado' => 220.00,
            'aporte_mensal' => 50.00
        ],
        [
            'id' => 2,
            'nome' => 'Curso Técnico de Informática',
            'valor_total' => 180.00,
            'valor_guardado' => 180.00,
            'aporte_mensal' => 60.00
        ],
        [
            'id' => 3,
            'nome' => 'Reserva de Emergência Jovem',
            'valor_total' => 200.00,
            'valor_guardado' => 90.00,
            'aporte_mensal' => 30.00
        ]
    ];

    $quizzes_realizados = [
        [
            'titulo' => 'Básico de Poupança',
            'acertos' => 3,
            'total' => 3,
            'xp' => 20,
            'data' => date('d/m/Y', strtotime('-20 days'))
        ],
        [
            'titulo' => 'Consumo Consciente',
            'acertos' => 3,
            'total' => 3,
            'xp' => 25,
            'data' => date('d/m/Y', strtotime('-12 days'))
        ],
        [
            'titulo' => 'Juros e Investimentos',
            'acertos' => 2,
            'total' => 3,
            'xp' => 20,
            'data' => date('d/m/Y', strtotime('-3 days'))
        ]
    ];
}

// Consolidação de Cálculos de Gamificação
$aluno_nivel = calcular_nivel($aluno_xp);

// Cálculos de Metas
$total_metas = count($lista_metas);
$metas_concluidas = 0;
$metas_ativas = 0;
$total_economizado = 0.0;
$total_objetivo = 0.0;

foreach ($lista_metas as $m) {
    $guardado = floatval($m['valor_guardado'] ?? 0);
    $alvo = floatval($m['valor_total'] ?? 0);
    $total_economizado += $guardado;
    $total_objetivo += $alvo;
    if ($guardado >= $alvo && $alvo > 0) {
        $metas_concluidas++;
    } else {
        $metas_ativas++;
    }
}

$taxa_geral_economia = ($total_objetivo > 0) ? min(100, round(($total_economizado / $total_objetivo) * 100, 1)) : 0;

// Cálculos de Quizzes
$total_quizzes_concluidos = count($quizzes_realizados);
$total_acertos = 0;
$total_questoes = 0;
$total_xp_quizzes = 0;
$tem_gabarito = false;

foreach ($quizzes_realizados as $qr) {
    $total_acertos += $qr['acertos'];
    $total_questoes += $qr['total'];
    $total_xp_quizzes += $qr['xp'];
    if ($qr['total'] > 0 && $qr['acertos'] === $qr['total']) {
        $tem_gabarito = true;
    }
}

$aproveitamento_quizzes = ($total_questoes > 0) ? round(($total_acertos / $total_questoes) * 100, 1) : 0;

// Consolidação de Medalhas / Badges
$medalhas = [
    [
        'icone' => '🌱',
        'titulo' => 'Primeiro Passo',
        'descricao' => 'Guardou os primeiros R$ 10,00',
        'desbloqueada' => ($total_economizado >= 10)
    ],
    [
        'icone' => '🎯',
        'titulo' => 'Clube dos 100',
        'descricao' => 'Acumulou mais de R$ 100,00 poupados',
        'desbloqueada' => ($total_economizado >= 100)
    ],
    [
        'icone' => '📋',
        'titulo' => 'Visionário',
        'descricao' => 'Criou 2 ou mais metas de planejamento',
        'desbloqueada' => ($total_metas >= 2)
    ],
    [
        'icone' => '👑',
        'titulo' => 'Mestre da Poupança',
        'descricao' => 'Concluiu 100% de uma meta financeira',
        'desbloqueada' => ($metas_concluidas >= 1)
    ],
    [
        'icone' => '🧠',
        'titulo' => 'Mente Financeira',
        'descricao' => 'Concluiu ao menos um quiz sobre finanças',
        'desbloqueada' => ($total_quizzes_concluidos >= 1)
    ],
    [
        'icone' => '💯',
        'titulo' => 'Gabarito Nota 10',
        'descricao' => 'Acertou 100% das questões em um desafio',
        'desbloqueada' => $tem_gabarito
    ],
    [
        'icone' => '⭐',
        'titulo' => 'Investidor Dedicado',
        'descricao' => 'Alcançou mais de 100 XP no programa',
        'desbloqueada' => ($aluno_xp >= 100)
    ]
];

$total_medalhas_ganhas = count(array_filter($medalhas, fn($med) => $med['desbloqueada']));

// Hash de validação / autenticidade simulado
$codigo_autenticacao = 'PA-' . strtoupper(substr(md5($aluno_email . 'poupapp_bncc_salt'), 0, 4)) . '-' . strtoupper(substr(md5($aluno_matricula), 0, 4));
$data_emissao = date('d/m/Y \à\s H:i');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Desempenho & Certificado - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Barra de Ações (Tela) */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
            background: #ffffff;
            padding: 16px 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-imprimir {
            background-color: var(--verde);
            color: #ffffff;
        }
        .btn-imprimir:hover {
            background-color: var(--verde-escuro);
            transform: translateY(-1px);
        }
        .btn-voltar {
            background-color: #f1f5f9;
            color: #475569;
        }
        .btn-voltar:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }

        /* Banner de aviso para visitantes / modo convidado */
        .banner-aviso-guest {
            background-color: #eff6ff;
            border-left: 5px solid #3b82f6;
            color: #1e40af;
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.92rem;
            line-height: 1.5;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .banner-aviso-guest a {
            color: #1d4ed8;
            font-weight: 700;
            text-decoration: underline;
        }

        /* Folha do Documento Acadêmico */
        .doc-certificado {
            background: #ffffff;
            border: 2px solid #cbd5e1;
            border-radius: 16px;
            padding: 40px 48px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            margin-bottom: 40px;
            position: relative;
        }

        /* Cabeçalho Oficial */
        .doc-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #1e3c72;
            padding-bottom: 24px;
            margin-bottom: 28px;
            gap: 20px;
        }
        .doc-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .doc-brand-icon {
            font-size: 2.8rem;
        }
        .doc-title h2 {
            font-size: 1.5rem;
            color: #1e3c72;
            font-weight: 800;
            letter-spacing: -0.01em;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .doc-title p {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .doc-header-tag {
            text-align: right;
            font-size: 0.8rem;
            color: #475569;
            line-height: 1.4;
            background: #f8fafc;
            padding: 10px 16px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        /* Seção de Identificação */
        .doc-section-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #1e3c72;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-left: 4px solid var(--azul);
            padding-left: 10px;
            margin: 28px 0 16px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .identificacao-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 20px;
        }
        .ident-item label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .ident-item span {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
        }

        /* Painel Consolidado de Gamificação e Finanças */
        .kpi-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-top: 14px;
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .kpi-card.destaque-nivel {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border-color: #86efac;
        }
        .kpi-card.destaque-xp {
            background: linear-gradient(135deg, #fefce8, #fef08a);
            border-color: #fde047;
        }
        .kpi-card.destaque-dinheiro {
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            border-color: #bfdbfe;
        }
        .kpi-card-icon {
            font-size: 1.6rem;
            margin-bottom: 4px;
        }
        .kpi-card-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 4px;
        }
        .kpi-card-value {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a;
        }
        .kpi-card-sub {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 3px;
        }

        /* Tabelas Oficiais */
        .tabela-relatorio {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.88rem;
            margin-top: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }
        .tabela-relatorio th {
            background: #f1f5f9;
            color: #334155;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.04em;
            padding: 10px 14px;
            text-align: left;
            border-bottom: 2px solid #cbd5e1;
        }
        .tabela-relatorio td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }
        .tabela-relatorio tr:last-child td {
            border-bottom: none;
        }
        .tabela-relatorio tr:nth-child(even) td {
            background-color: #fbfcfe;
        }
        .badge-status {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .status-sucesso {
            background-color: #dcfce7;
            color: #15803d;
        }
        .status-ativo {
            background-color: #dbeafe;
            color: #1d4ed8;
        }

        /* Grade de Medalhas / Badges */
        .medalhas-relatorio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 12px;
            margin-top: 12px;
        }
        .medalha-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .medalha-item.desbloqueada {
            border-color: #bbf7d0;
            background: #f0fdf4;
        }
        .medalha-item.bloqueada {
            opacity: 0.55;
            background: #f8fafc;
            border-style: dashed;
        }
        .medalha-icon {
            font-size: 1.7rem;
            line-height: 1;
        }
        .medalha-info h4 {
            font-size: 0.83rem;
            color: #0f172a;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .medalha-info p {
            font-size: 0.72rem;
            color: #64748b;
            line-height: 1.25;
        }

        /* Campo Formal de Assinaturas */
        .doc-assinaturas {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            margin-top: 55px;
            padding-top: 15px;
            page-break-inside: avoid;
        }
        .campo-assinatura {
            flex: 1;
            text-align: center;
        }
        .linha-assinatura {
            border-top: 1.5px solid #334155;
            margin-bottom: 8px;
        }
        .campo-assinatura .nome-assinante {
            font-size: 0.92rem;
            font-weight: 800;
            color: #0f172a;
        }
        .campo-assinatura .cargo-assinante {
            font-size: 0.78rem;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* Rodapé Oficial */
        .doc-footer {
            margin-top: 40px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.75rem;
            color: #64748b;
        }
        .doc-footer-selo {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: #1e3c72;
        }

        /* ===================================================
           REGRAS ESPECÍFICAS DE IMPRESSÃO (@media print)
           =================================================== */
        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm 15mm;
            }

            body {
                background: #ffffff !important;
                background-image: none !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #000000 !important;
            }

            .container {
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            /* Oculta totalmente menus, botões de ação e alertas de navegação */
            .main-header,
            .action-bar,
            .banner-aviso-guest,
            .nav-dropdown,
            .no-print,
            button,
            a[href^="index.php"],
            a[href^="login.php"],
            a[href^="cadastro.php"] {
                display: none !important;
            }

            /* Estilização da Folha para Impressão */
            .doc-certificado {
                box-shadow: none !important;
                border: 2px solid #1e3c72 !important;
                border-radius: 8px !important;
                padding: 24px 28px !important;
                margin: 0 !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .doc-header {
                padding-bottom: 16px !important;
                margin-bottom: 20px !important;
            }

            .doc-section-title {
                margin: 20px 0 10px 0 !important;
            }

            .kpi-card {
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
            }

            .tabela-relatorio th,
            .tabela-relatorio td {
                padding: 7px 10px !important;
            }

            .medalha-item {
                border: 1px solid #cbd5e1 !important;
                background: #ffffff !important;
            }

            .doc-assinaturas {
                margin-top: 45px !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .doc-footer {
                margin-top: 25px !important;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <!-- Barra de Ações (Visível apenas na tela) -->
        <div class="action-bar no-print">
            <a href="index.php" class="btn-action btn-voltar">
                <span>←</span> Voltar ao Painel
            </a>
            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="button" onclick="window.print()" class="btn-action btn-imprimir">
                    <span>🖨️</span> Imprimir / Salvar PDF
                </button>
            </div>
        </div>

        <?php if (!$is_logado): ?>
            <!-- Aviso Educacional para Modo Visitante -->
            <div class="banner-aviso-guest no-print">
                <span style="font-size: 1.4rem;">💡</span>
                <div>
                    <strong>Modo de Demonstração Acadêmica:</strong> Você está visualizando o modelo com dados pedagógicos simulados. 
                    Para salvar seu progresso real, acumular pontos de XP e emitir certificados oficiais em seu nome, 
                    <a href="login.php">faça login</a> ou <a href="cadastro.php">crie sua conta gratuita</a>.
                </div>
            </div>
        <?php endif; ?>

        <!-- FOLHA OFICIAL DO CERTIFICADO / RELATÓRIO ACADÊMICO -->
        <article class="doc-certificado">
            
            <!-- Cabeçalho Oficial -->
            <header class="doc-header">
                <div class="doc-brand">
                    <span class="doc-brand-icon">🎓</span>
                    <div class="doc-title">
                        <h2>Relatório de Desempenho & Certificado</h2>
                        <p>Programa de Educação Financeira Escolar • PoupApp</p>
                    </div>
                </div>
                <div class="doc-header-tag">
                    <div><strong>BNCC:</strong> EM13MAT303 • EM13CHS102</div>
                    <div><strong>Emissão:</strong> <?php echo htmlspecialchars($data_emissao); ?></div>
                    <div><strong>Autenticação:</strong> <code><?php echo htmlspecialchars($codigo_autenticacao); ?></code></div>
                </div>
            </header>

            <!-- 1. Identificação do Aluno -->
            <section>
                <div class="doc-section-title">
                    <span>👤</span> 1. Identificação do Estudante
                </div>
                <div class="identificacao-grid">
                    <div class="ident-item">
                        <label>Nome Completo do Aluno</label>
                        <span><?php echo htmlspecialchars($aluno_nome); ?></span>
                    </div>
                    <div class="ident-item">
                        <label>Registro / Matrícula</label>
                        <span><?php echo htmlspecialchars($aluno_matricula); ?></span>
                    </div>
                    <div class="ident-item">
                        <label>E-mail Cadastrado</label>
                        <span><?php echo htmlspecialchars($aluno_email); ?></span>
                    </div>
                    <div class="ident-item">
                        <label>Data de Início no Programa</label>
                        <span><?php echo htmlspecialchars($data_inicio); ?></span>
                    </div>
                    <div class="ident-item">
                        <label>Situação no Curso</label>
                        <span style="color: #16a34a;">● Matrícula Regular / Ativo</span>
                    </div>
                </div>
            </section>

            <!-- 2. Consolidação de Gamificação e Desempenho -->
            <section>
                <div class="doc-section-title">
                    <span>🏆</span> 2. Consolidação de Gamificação e Aprendizado
                </div>
                <div class="kpi-cards-grid">
                    <div class="kpi-card destaque-nivel">
                        <div class="kpi-card-icon"><?php echo $aluno_nivel['badge']; ?></div>
                        <div class="kpi-card-label">Nível de Domínio</div>
                        <div class="kpi-card-value" style="font-size: 1.15rem; color: <?php echo $aluno_nivel['cor']; ?>;">
                            <?php echo htmlspecialchars($aluno_nivel['titulo']); ?>
                        </div>
                        <div class="kpi-card-sub">Evolução do Estudante</div>
                    </div>
                    
                    <div class="kpi-card destaque-xp">
                        <div class="kpi-card-icon">⭐</div>
                        <div class="kpi-card-label">Pontuação Total</div>
                        <div class="kpi-card-value"><?php echo $aluno_xp; ?> XP</div>
                        <div class="kpi-card-sub">Experiência acumulada</div>
                    </div>

                    <div class="kpi-card destaque-dinheiro">
                        <div class="kpi-card-icon">💰</div>
                        <div class="kpi-card-label">Economizado em Metas</div>
                        <div class="kpi-card-value">R$ <?php echo number_format($total_economizado, 2, ',', '.'); ?></div>
                        <div class="kpi-card-sub"><?php echo $taxa_geral_economia; ?>% do montante planejado</div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-card-icon">🎯</div>
                        <div class="kpi-card-label">Metas Cumpridas</div>
                        <div class="kpi-card-value"><?php echo $metas_concluidas; ?> / <?php echo $total_metas; ?></div>
                        <div class="kpi-card-sub"><?php echo $metas_ativas; ?> meta(s) em andamento</div>
                    </div>
                </div>
            </section>

            <!-- 3. Avaliação Teórica e Quizzes Realizados -->
            <section>
                <div class="doc-section-title">
                    <span>📝</span> 3. Avaliação Teórica & Quizzes de Educação Financeira
                </div>
                <?php if (!empty($quizzes_realizados)): ?>
                    <table class="tabela-relatorio">
                        <thead>
                            <tr>
                                <th>Desafio / Módulo</th>
                                <th style="text-align: center;">Perguntas</th>
                                <th style="text-align: center;">Acertos</th>
                                <th style="text-align: center;">Aproveitamento</th>
                                <th style="text-align: center;">XP Ganho</th>
                                <th style="text-align: center;">Conclusão</th>
                                <th style="text-align: center;">Situação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($quizzes_realizados as $q): 
                                $perc = ($q['total'] > 0) ? round(($q['acertos'] / $q['total']) * 100, 1) : 0;
                            ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($q['titulo']); ?></strong></td>
                                    <td style="text-align: center;"><?php echo $q['total']; ?></td>
                                    <td style="text-align: center; font-weight: 700; color: #16a34a;"><?php echo $q['acertos']; ?></td>
                                    <td style="text-align: center; font-weight: 700;"><?php echo $perc; ?>%</td>
                                    <td style="text-align: center;">+<?php echo $q['xp']; ?> XP</td>
                                    <td style="text-align: center; color: #64748b;"><?php echo htmlspecialchars($q['data']); ?></td>
                                    <td style="text-align: center;">
                                        <?php if ($perc >= 70): ?>
                                            <span class="badge-status status-sucesso">Aprovado</span>
                                        <?php else: ?>
                                            <span class="badge-status status-ativo">Em Progresso</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr style="background: #f8fafc; font-weight: 700;">
                                <td>Média Geral Consolidada</td>
                                <td style="text-align: center;"><?php echo $total_questoes; ?></td>
                                <td style="text-align: center; color: #16a34a;"><?php echo $total_acertos; ?></td>
                                <td style="text-align: center; color: #1e3c72;"><?php echo $aproveitamento_quizzes; ?>%</td>
                                <td style="text-align: center;">+<?php echo $total_xp_quizzes; ?> XP</td>
                                <td colspan="2" style="text-align: center;">
                                    <?php echo ($aproveitamento_quizzes >= 70) ? 'Excelente Letramento Teórico' : 'Participação Ativa'; ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                <?php else: ?>
                    <p style="color: #64748b; font-size: 0.9rem; padding: 12px 0;">
                        Nenhum quiz avaliativo foi realizado até o momento. Acesse a aba <strong>Quizzes & Desafios</strong> para registrar seu aproveitamento teórico.
                    </p>
                <?php endif; ?>
            </section>

            <!-- 4. Planejamento Orçamentário e Metas Poupadas -->
            <section>
                <div class="doc-section-title">
                    <span>🎯</span> 4. Planejamento Orçamentário & Metas Financeiras
                </div>
                <?php if (!empty($lista_metas)): ?>
                    <table class="tabela-relatorio">
                        <thead>
                            <tr>
                                <th>Objetivo Planejado</th>
                                <th style="text-align: right;">Alvo Previsto</th>
                                <th style="text-align: right;">Valor Guardado</th>
                                <th style="text-align: center;">Progresso</th>
                                <th style="text-align: center;">Situação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lista_metas as $meta): 
                                $v_alvo = floatval($meta['valor_total'] ?? 0);
                                $v_guardado = floatval($meta['valor_guardado'] ?? 0);
                                $pct = ($v_alvo > 0) ? min(100, round(($v_guardado / $v_alvo) * 100, 1)) : 0;
                                $concluida = ($v_guardado >= $v_alvo && $v_alvo > 0);
                            ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($meta['nome']); ?></strong></td>
                                    <td style="text-align: right;">R$ <?php echo number_format($v_alvo, 2, ',', '.'); ?></td>
                                    <td style="text-align: right; font-weight: 700; color: #15803d;">R$ <?php echo number_format($v_guardado, 2, ',', '.'); ?></td>
                                    <td style="text-align: center;">
                                        <div style="font-weight: 700; font-size: 0.85rem;"><?php echo $pct; ?>%</div>
                                    </td>
                                    <td style="text-align: center;">
                                        <?php if ($concluida): ?>
                                            <span class="badge-status status-sucesso">Meta Atingida 🎉</span>
                                        <?php else: ?>
                                            <span class="badge-status status-ativo">Poupando ⏳</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #64748b; font-size: 0.9rem; padding: 12px 0;">
                        Nenhuma meta cadastrada no momento. Cadastre objetivos em <strong>Minhas Metas</strong> para demonstrar sua capacidade de planejamento e poupança.
                    </p>
                <?php endif; ?>
            </section>

            <!-- 5. Conquistas e Medalhas de Competência -->
            <section>
                <div class="doc-section-title">
                    <span>🏅</span> 5. Medalhas e Habilidades Comprovadas (<?php echo $total_medalhas_ganhas; ?>/<?php echo count($medalhas); ?> Conquistadas)
                </div>
                <div class="medalhas-relatorio-grid">
                    <?php foreach ($medalhas as $med): ?>
                        <div class="medalha-item <?php echo $med['desbloqueada'] ? 'desbloqueada' : 'bloqueada'; ?>">
                            <div class="medalha-icon"><?php echo $med['icone']; ?></div>
                            <div class="medalha-info">
                                <h4>
                                    <?php echo htmlspecialchars($med['titulo']); ?>
                                    <?php if ($med['desbloqueada']): ?>
                                        <span style="color: #16a34a; font-size: 0.75rem;">✓</span>
                                    <?php endif; ?>
                                </h4>
                                <p><?php echo htmlspecialchars($med['descricao']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- 6. Campos Formais de Assinatura (Docente / Avaliador e Aluno) -->
            <section class="doc-assinaturas">
                <div class="campo-assinatura">
                    <div class="linha-assinatura"></div>
                    <div class="nome-assinante">Professor(a) / Avaliador(a) Pedagógico(a)</div>
                    <div class="cargo-assinante">Responsável pela Disciplina / Projeto PoupApp</div>
                </div>

                <div class="campo-assinatura">
                    <div class="linha-assinatura"></div>
                    <div class="nome-assinante"><?php echo htmlspecialchars($aluno_nome); ?></div>
                    <div class="cargo-assinante">Estudante Participante • Matrícula <?php echo htmlspecialchars($aluno_matricula); ?></div>
                </div>
            </section>

            <!-- Rodapé Institucional -->
            <footer class="doc-footer">
                <div class="doc-footer-selo">
                    <span>🏛️</span>
                    <span>Documento oficial de avaliação pedagógica • PoupApp Educação Financeira</span>
                </div>
                <div>
                    Certificação emitida em <?php echo htmlspecialchars($data_emissao); ?> • Autenticidade: <code><?php echo htmlspecialchars($codigo_autenticacao); ?></code>
                </div>
            </footer>

        </article>
    </div>

</body>
</html>