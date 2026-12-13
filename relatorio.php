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

    // Formata quizzes do usuário (melhor desempenho por quiz_id)
    $quizzes_processados = [];
    foreach ($historico_quizzes_raw as $hq) {
        $qid = (int)$hq['quiz_id'];
        if (!isset($quizzes_processados[$qid]) || $quizzes_processados[$qid]['acertos'] < (int)$hq['acertos']) {
            $nome_quiz = $quizzes_catalogo[$qid]['titulo'] ?? ("Desafio #" . $qid);
            $quizzes_processados[$qid] = [
                'quiz_id' => $qid,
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

    $quizzes_processados = [
        1 => [
            'quiz_id' => 1,
            'titulo' => 'Básico de Poupança',
            'acertos' => 3,
            'total' => 3,
            'xp' => 20,
            'data' => date('d/m/Y', strtotime('-20 days'))
        ],
        2 => [
            'quiz_id' => 2,
            'titulo' => 'Consumo Consciente',
            'acertos' => 3,
            'total' => 3,
            'xp' => 25,
            'data' => date('d/m/Y', strtotime('-12 days'))
        ],
        3 => [
            'quiz_id' => 3,
            'titulo' => 'Juros e Investimentos',
            'acertos' => 2,
            'total' => 3,
            'xp' => 20,
            'data' => date('d/m/Y', strtotime('-3 days'))
        ]
    ];
    $quizzes_realizados = array_values($quizzes_processados);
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
    <title>Relatório de Desempenho &amp; Certificado - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ===================================================
           BARRA SUPERIOR LIMPA (SOMENTE TELA — RF-01)
           =================================================== */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
            background: #ffffff;
            padding: 12px 18px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
        }
        .btn-voltar {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #1e293b;
        }
        .btn-voltar:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .btn-imprimir {
            background-color: #0f172a;
            color: #ffffff;
        }
        .btn-imprimir:hover {
            background-color: #1e293b;
        }

        /* Aviso discreto para visitantes / modo demonstração */
        .banner-aviso-guest {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 3px solid #0f172a;
            color: #334155;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 0.85rem;
            line-height: 1.5;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .banner-aviso-guest a {
            color: #0f172a;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        /* ===================================================
           FOLHA OFICIAL DO CERTIFICADO / DOCUMENTO (RF-02)
           =================================================== */
        .doc-certificado {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 5px solid #0f172a;
            border-radius: 10px;
            padding: 32px 38px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            margin-bottom: 36px;
            color: #1e293b;
        }

        /* Cabeçalho Institucional */
        .doc-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            border-bottom: 1.5px solid #0f172a;
            padding-bottom: 18px;
            margin-bottom: 20px;
            gap: 20px;
            flex-wrap: wrap;
        }
        .doc-brand-inst {
            font-size: 0.76rem;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 2px;
        }
        .doc-brand-disc {
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }
        .doc-title h2 {
            font-size: 1.42rem;
            color: #0f172a;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.2;
            margin-bottom: 4px;
        }
        .doc-title p {
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 600;
            letter-spacing: 0.02em;
        }
        .doc-header-tag {
            text-align: right;
            font-size: 0.75rem;
            color: #334155;
            line-height: 1.55;
            background: #f8fafc;
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            font-variant-numeric: tabular-nums;
        }
        .doc-header-tag code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 700;
            color: #0f172a;
            background: #e2e8f0;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 0.72rem;
        }

        /* Títulos de Seção */
        .doc-section {
            margin-bottom: 18px;
        }
        .doc-section-title {
            font-size: 0.78rem;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 5px;
            margin: 0 0 10px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .doc-section-sub {
            font-size: 0.72rem;
            font-weight: 600;
            color: #64748b;
            text-transform: none;
            letter-spacing: 0;
        }

        /* Identificação do Estudante (RF-03) */
        .identificacao-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 10px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            break-inside: avoid;
        }
        .ident-item label {
            display: block;
            font-size: 0.66rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 2px;
        }
        .ident-item span {
            font-size: 0.88rem;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
            font-variant-numeric: tabular-nums;
        }
        .ident-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #0f172a;
        }
        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #16a34a;
            display: inline-block;
        }

        /* 4 KPIs Uniformes e Limpos (RF-03) */
        .kpi-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            break-inside: avoid;
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 14px;
            text-align: left;
            font-variant-numeric: tabular-nums;
        }
        .kpi-card-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 4px;
        }
        .kpi-card-value {
            font-size: 1.2rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }
        .kpi-card-value.kpi-nivel {
            font-size: 1.02rem;
        }
        .kpi-card-sub {
            font-size: 0.72rem;
            color: #64748b;
            margin-top: 3px;
            font-variant-numeric: tabular-nums;
        }

        /* Tabelas Enxutas (RF-04) */
        .tabela-relatorio {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.82rem;
            border: 1px solid #e2e8f0;
            font-variant-numeric: tabular-nums;
        }
        .tabela-relatorio th {
            background: #f8fafc;
            color: #0f172a;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.68rem;
            letter-spacing: 0.05em;
            padding: 8px 10px;
            text-align: left;
            border-bottom: 1.5px solid #0f172a;
        }
        .tabela-relatorio td {
            padding: 7px 10px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }
        .tabela-relatorio tbody tr:last-child td {
            border-bottom: none;
        }
        .tabela-relatorio tfoot td {
            background: #f8fafc;
            border-top: 1px solid #cbd5e1;
            font-weight: 700;
            color: #0f172a;
            padding: 8px 10px;
        }
        .badge-status {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            white-space: nowrap;
            border: 1px solid transparent;
        }
        .status-sucesso {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }
        .status-ativo {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #334155;
        }
        .status-pendente {
            background-color: #ffffff;
            border-color: #e2e8f0;
            color: #64748b;
        }

        /* Medalhas em Chips Horizontais Compactos (RF-04) */
        .medalhas-chips-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .medalha-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 0.76rem;
            line-height: 1.2;
            border: 1px solid #e2e8f0;
        }
        .medalha-chip.desbloqueada {
            background: #f8fafc;
            border-color: #0f172a;
            color: #0f172a;
            font-weight: 700;
        }
        .medalha-chip.bloqueada {
            background: #ffffff;
            border-style: dashed;
            border-color: #cbd5e1;
            color: #94a3b8;
            font-weight: 500;
        }
        .medalha-chip-check {
            color: #16a34a;
            font-weight: 800;
            font-size: 0.75rem;
        }

        /* Campo Formal de Assinaturas (RF-05) */
        .doc-assinaturas {
            display: flex;
            justify-content: space-between;
            gap: 44px;
            margin-top: 38px;
            padding-top: 10px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .campo-assinatura {
            flex: 1;
            text-align: center;
        }
        .linha-assinatura {
            border-top: 1.2px solid #0f172a;
            margin-bottom: 7px;
        }
        .campo-assinatura .nome-assinante {
            font-size: 0.88rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .campo-assinatura .cargo-assinante {
            font-size: 0.72rem;
            color: #475569;
            font-weight: 600;
            line-height: 1.35;
        }

        /* Rodapé Oficial */
        .doc-footer {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 0.72rem;
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }
        .doc-footer-selo {
            font-weight: 700;
            color: #0f172a;
        }
        .doc-footer code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #0f172a;
            font-weight: 700;
        }

        /* Responsividade em Tela */
        @media (max-width: 768px) {
            .doc-certificado {
                padding: 22px 18px;
            }
            .kpi-cards-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .doc-header-tag {
                text-align: left;
                width: 100%;
            }
            .doc-assinaturas {
                flex-direction: column;
                gap: 28px;
            }
        }

        /* ===================================================
           REGRAS ESPECÍFICAS DE IMPRESSÃO (@media print)
           =================================================== */
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm 12mm;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            body {
                background: #ffffff !important;
                background-image: none !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #0f172a !important;
            }

            .container {
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            /* Oculta totalmente cabeçalho do site, barra de ações, avisos e botões */
            .main-header,
            .action-bar,
            .banner-aviso-guest,
            .nav-dropdown,
            .no-print,
            button {
                display: none !important;
            }

            /* Folha A4 com borda limpa #0f172a */
            .doc-certificado {
                box-shadow: none !important;
                border: 1.5px solid #0f172a !important;
                border-top: 5px solid #0f172a !important;
                border-radius: 0 !important;
                padding: 18px 22px !important;
                margin: 0 !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .doc-header {
                padding-bottom: 12px !important;
                margin-bottom: 14px !important;
            }

            .doc-section {
                margin-bottom: 12px !important;
            }

            .kpi-cards-grid {
                grid-template-columns: repeat(4, 1fr) !important;
                gap: 8px !important;
            }

            .kpi-card {
                padding: 9px 10px !important;
            }

            .tabela-relatorio th,
            .tabela-relatorio td,
            .tabela-relatorio tfoot td {
                padding: 5px 8px !important;
                font-size: 0.76rem !important;
            }

            .medalha-chip {
                padding: 3px 9px !important;
                font-size: 0.72rem !important;
            }

            .doc-assinaturas {
                margin-top: 28px !important;
                gap: 36px !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .doc-footer {
                margin-top: 16px !important;
                padding-top: 10px !important;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <!-- Barra Superior Limpa (Somente Tela — RF-01) -->
        <div class="action-bar no-print">
            <a href="index.php" class="btn-action btn-voltar">
                <span>←</span> Voltar ao Painel
            </a>
            <button type="button" onclick="window.print()" class="btn-action btn-imprimir">
                <span>🖨️</span> Imprimir / Salvar PDF
            </button>
        </div>

        <?php if (!$is_logado): ?>
            <!-- Aviso discreto para Modo Visitante / Demonstração -->
            <div class="banner-aviso-guest no-print">
                <span>ℹ️</span>
                <div>
                    <strong>Modo de Demonstração:</strong> visualizando modelo ilustrativo com dados pedagógicos simulados.
                    Para emitir o documento oficial com seu progresso real, <a href="login.php">faça login</a> ou <a href="cadastro.php">crie sua conta</a>.
                </div>
            </div>
        <?php endif; ?>

        <!-- FOLHA OFICIAL DO CERTIFICADO / RELATÓRIO ACADÊMICO -->
        <article class="doc-certificado">

            <!-- Cabeçalho Institucional Oficial (RF-02) -->
            <header class="doc-header">
                <div class="doc-title">
                    <div class="doc-brand-inst">FAISP - Faculdade Interativa de São Paulo</div>
                    <div class="doc-brand-disc">Prática de Pesquisa III</div>
                    <h2>Relatório de Desempenho &amp; Certificado</h2>
                    <p>PoupApp • Educação Financeira para o Ensino Médio</p>
                </div>
                <div class="doc-header-tag">
                    <div><strong>BNCC:</strong> EM13MAT303 • EM13CHS102</div>
                    <div><strong>Emissão:</strong> <?php echo htmlspecialchars($data_emissao); ?></div>
                    <div><strong>Autenticidade:</strong> <code><?php echo htmlspecialchars($codigo_autenticacao); ?></code></div>
                </div>
            </header>

            <!-- 1. Identificação do Estudante (RF-03) -->
            <section class="doc-section">
                <h3 class="doc-section-title">
                    <span>1. Identificação do Estudante</span>
                </h3>
                <div class="identificacao-grid">
                    <div class="ident-item">
                        <label>Estudante</label>
                        <span><?php echo htmlspecialchars($aluno_nome); ?></span>
                    </div>
                    <div class="ident-item">
                        <label>Matrícula</label>
                        <span><?php echo htmlspecialchars($aluno_matricula); ?></span>
                    </div>
                    <div class="ident-item">
                        <label>E-mail</label>
                        <span><?php echo htmlspecialchars($aluno_email); ?></span>
                    </div>
                    <div class="ident-item">
                        <label>Início no Programa</label>
                        <span><?php echo htmlspecialchars($data_inicio); ?></span>
                    </div>
                    <div class="ident-item">
                        <label>Situação</label>
                        <span class="ident-status"><span class="status-dot"></span> Regular / Ativo</span>
                    </div>
                </div>
            </section>

            <!-- 2. Indicadores Consolidados (4 KPIs Uniformes — RF-03) -->
            <section class="doc-section">
                <h3 class="doc-section-title">
                    <span>2. Indicadores Consolidados de Desempenho</span>
                </h3>
                <div class="kpi-cards-grid">
                    <div class="kpi-card">
                        <div class="kpi-card-label">Nível de Domínio</div>
                        <div class="kpi-card-value kpi-nivel">
                            <?php echo $aluno_nivel['badge'] . ' ' . htmlspecialchars($aluno_nivel['titulo']); ?>
                        </div>
                        <div class="kpi-card-sub">Classificação atual</div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-card-label">Pontuação Total (XP)</div>
                        <div class="kpi-card-value"><?php echo $aluno_xp; ?> XP</div>
                        <div class="kpi-card-sub">Experiência acumulada</div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-card-label">Economizado em Metas</div>
                        <div class="kpi-card-value">R$ <?php echo number_format($total_economizado, 2, ',', '.'); ?></div>
                        <div class="kpi-card-sub"><?php echo $taxa_geral_economia; ?>% do montante planejado</div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-card-label">Desempenho Geral</div>
                        <div class="kpi-card-value"><?php echo $aproveitamento_quizzes; ?>%</div>
                        <div class="kpi-card-sub"><?php echo $total_quizzes_concluidos; ?>/<?php echo count($quizzes_catalogo); ?> quizzes • <?php echo $metas_concluidas; ?>/<?php echo $total_metas; ?> metas</div>
                    </div>
                </div>
            </section>

            <!-- 3. Avaliação Teórica e Quizzes (RF-04) -->
            <section class="doc-section">
                <h3 class="doc-section-title">
                    <span>3. Avaliação Teórica &amp; Quizzes de Educação Financeira</span>
                    <span class="doc-section-sub"><?php echo $total_quizzes_concluidos; ?> de <?php echo count($quizzes_catalogo); ?> desafios concluídos</span>
                </h3>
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
                        <?php foreach ($quizzes_catalogo as $qid => $q_cat):
                            $q_real = $quizzes_processados[$qid] ?? null;
                            if ($q_real):
                                $perc = ($q_real['total'] > 0) ? round(($q_real['acertos'] / $q_real['total']) * 100, 1) : 0;
                        ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($q_cat['titulo']); ?></strong></td>
                                <td style="text-align: center;"><?php echo $q_real['total']; ?></td>
                                <td style="text-align: center; font-weight: 700;"><?php echo $q_real['acertos']; ?></td>
                                <td style="text-align: center; font-weight: 700;"><?php echo $perc; ?>%</td>
                                <td style="text-align: center;">+<?php echo $q_real['xp']; ?> XP</td>
                                <td style="text-align: center; color: #64748b;"><?php echo htmlspecialchars($q_real['data']); ?></td>
                                <td style="text-align: center;">
                                    <?php if ($perc >= 70): ?>
                                        <span class="badge-status status-sucesso">Aprovado</span>
                                    <?php else: ?>
                                        <span class="badge-status status-ativo">Em Progresso</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td style="color: #64748b;"><?php echo htmlspecialchars($q_cat['titulo']); ?></td>
                                <td style="text-align: center; color: #64748b;"><?php echo $q_cat['perguntas']; ?></td>
                                <td style="text-align: center; color: #94a3b8;">—</td>
                                <td style="text-align: center; color: #94a3b8;">—</td>
                                <td style="text-align: center; color: #94a3b8;">0 / <?php echo $q_cat['xp_max']; ?> XP</td>
                                <td style="text-align: center; color: #94a3b8;">—</td>
                                <td style="text-align: center;">
                                    <span class="badge-status status-pendente">Pendente</span>
                                </td>
                            </tr>
                        <?php endif; endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Média Geral Consolidada (<?php echo $total_quizzes_concluidos; ?> concluído<?php echo $total_quizzes_concluidos === 1 ? '' : 's'; ?>)</td>
                            <td style="text-align: center;"><?php echo $total_questoes; ?></td>
                            <td style="text-align: center;"><?php echo $total_acertos; ?></td>
                            <td style="text-align: center;"><?php echo $aproveitamento_quizzes; ?>%</td>
                            <td style="text-align: center;">+<?php echo $total_xp_quizzes; ?> XP</td>
                            <td colspan="2" style="text-align: center;">
                                <?php
                                if ($total_quizzes_concluidos === 0) {
                                    echo 'Aguardando realização';
                                } else {
                                    echo ($aproveitamento_quizzes >= 70) ? 'Letramento Teórico Satisfatório' : 'Participação Ativa';
                                }
                                ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </section>

            <!-- 4. Planejamento Orçamentário e Metas Financeiras (RF-04) -->
            <section class="doc-section">
                <h3 class="doc-section-title">
                    <span>4. Planejamento Orçamentário &amp; Metas Financeiras</span>
                    <span class="doc-section-sub"><?php echo $metas_concluidas; ?> concluída(s) • <?php echo $metas_ativas; ?> ativa(s)</span>
                </h3>
                <?php if (!empty($lista_metas)): ?>
                    <table class="tabela-relatorio">
                        <thead>
                            <tr>
                                <th>Objetivo Planejado</th>
                                <th style="text-align: right;">Valor Alvo</th>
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
                                    <td style="text-align: right; font-weight: 700;">R$ <?php echo number_format($v_guardado, 2, ',', '.'); ?></td>
                                    <td style="text-align: center; font-weight: 700;"><?php echo $pct; ?>%</td>
                                    <td style="text-align: center;">
                                        <?php if ($concluida): ?>
                                            <span class="badge-status status-sucesso">Concluída</span>
                                        <?php else: ?>
                                            <span class="badge-status status-ativo">Em Andamento</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #64748b; font-size: 0.84rem; padding: 6px 0;">
                        Nenhuma meta cadastrada no momento. Cadastre objetivos em <strong>Minhas Metas</strong> para registrar sua capacidade de planejamento.
                    </p>
                <?php endif; ?>
            </section>

            <!-- 5. Medalhas e Habilidades Comprovadas em Chips Horizontais (RF-04) -->
            <section class="doc-section">
                <h3 class="doc-section-title">
                    <span>5. Medalhas e Habilidades Comprovadas</span>
                    <span class="doc-section-sub"><?php echo $total_medalhas_ganhas; ?>/<?php echo count($medalhas); ?> conquistadas</span>
                </h3>
                <div class="medalhas-chips-wrap">
                    <?php foreach ($medalhas as $med): ?>
                        <span class="medalha-chip <?php echo $med['desbloqueada'] ? 'desbloqueada' : 'bloqueada'; ?>"
                              title="<?php echo htmlspecialchars($med['descricao']); ?>">
                            <span><?php echo $med['icone']; ?></span>
                            <span><?php echo htmlspecialchars($med['titulo']); ?></span>
                            <?php if ($med['desbloqueada']): ?>
                                <span class="medalha-chip-check">✓</span>
                            <?php endif; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- 6. Assinaturas Formais (RF-05) -->
            <section class="doc-assinaturas">
                <div class="campo-assinatura">
                    <div class="linha-assinatura"></div>
                    <div class="nome-assinante">Prof. Fernando Silva</div>
                    <div class="cargo-assinante">Prática de Pesquisa III • FAISP - Faculdade Interativa de São Paulo</div>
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
                    FAISP - Faculdade Interativa de São Paulo • PoupApp Educação Financeira
                </div>
                <div>
                    Emitido em <?php echo htmlspecialchars($data_emissao); ?> • Autenticidade: <code><?php echo htmlspecialchars($codigo_autenticacao); ?></code>
                </div>
            </footer>

        </article>
    </div>

</body>
</html>
