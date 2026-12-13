<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;
$nivel_info = $usuario_atual ? calcular_nivel($usuario_atual['xp']) : null;

// ========================================================
// Impacto Coletivo da Comunidade Escolar
// ========================================================
$impacto_poupado = 4580.00;
$impacto_quizzes = 156;
$impacto_metas = 42;

if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT COALESCE(SUM(valor_guardado), 0) FROM metas");
        $db_poupado = (float)$stmt->fetchColumn();
        if ($db_poupado > 0) {
            $impacto_poupado = max($impacto_poupado, $db_poupado);
        }

        $stmt = $pdo->query("SELECT COUNT(*) FROM historico_quiz");
        $db_quizzes = (int)$stmt->fetchColumn();
        if ($db_quizzes > 0) {
            $impacto_quizzes = max($impacto_quizzes, $db_quizzes);
        }

        $stmt = $pdo->query("SELECT COUNT(*) FROM metas WHERE valor_guardado >= valor_total AND valor_total > 0");
        $db_metas = (int)$stmt->fetchColumn();
        if ($db_metas > 0) {
            $impacto_metas = max($impacto_metas, $db_metas);
        }
    } catch (Exception $e) {}
}

// ========================================================
// Helpers para Tratamento de Alunos, Séries e Medalhas
// ========================================================
function obter_medalhas_aluno($xp) {
    if ($xp >= 250) return '🥇🏆⭐';
    if ($xp >= 150) return '🥈🎯⭐';
    if ($xp >= 80)  return '🥉🌱⭐';
    if ($xp >= 40)  return '🌱⭐';
    return '🌱';
}

function obter_avatar_aluno($nome, $id) {
    $avatars = ['🦉', '🚀', '💎', '🦁', '🌟', '⚡', '🦄', '🛡️', '🍀', '🎮', '🎨', '🦊', '🧑‍💻', '👩‍🔬', '🧑‍🎓'];
    $hash = crc32($nome . '_' . $id);
    return $avatars[abs($hash) % count($avatars)];
}

function obter_serie_aluno($nome, $id) {
    if (preg_match('/(1º|2º|3º)\s*Ano/i', $nome, $m)) {
        return $m[1] . ' Ano';
    }
    $series = ['1º Ano', '2º Ano', '3º Ano'];
    return $series[abs((int)$id) % 3];
}

function limpar_nome_aluno($nome) {
    return trim(preg_replace('/\s*\((1º|2º|3º)\s*Ano.*?\)/i', '', str_replace('(Você)', '', $nome)));
}

// ========================================================
// Colegas da Escola (Fictícios para composição pedagógica)
// ========================================================
$colegas_escola = [
    ['id' => 901, 'nome' => 'Beatriz Lima', 'serie' => '3º Ano', 'xp' => 380, 'avatar' => '🦉', 'medalhas' => '🥇🏆⭐'],
    ['id' => 902, 'nome' => 'Gabriel Santos', 'serie' => '2º Ano', 'xp' => 310, 'avatar' => '🚀', 'medalhas' => '🥈🎯⭐'],
    ['id' => 903, 'nome' => 'Camila Rocha', 'serie' => '1º Ano', 'xp' => 260, 'avatar' => '💎', 'medalhas' => '🥉🌱⭐'],
    ['id' => 904, 'nome' => 'Lucas Oliveira', 'serie' => '3º Ano', 'xp' => 210, 'avatar' => '🦁', 'medalhas' => '🏆⭐'],
    ['id' => 905, 'nome' => 'Mariana Alves', 'serie' => '2º Ano', 'xp' => 175, 'avatar' => '🌟', 'medalhas' => '🎯🌱'],
    ['id' => 906, 'nome' => 'Felipe Martins', 'serie' => '3º Ano', 'xp' => 140, 'avatar' => '⚡', 'medalhas' => '🚀⭐'],
    ['id' => 907, 'nome' => 'Larissa Souza', 'serie' => '1º Ano', 'xp' => 115, 'avatar' => '🦄', 'medalhas' => '🌱⭐'],
    ['id' => 908, 'nome' => 'Rafael Costa', 'serie' => '2º Ano', 'xp' => 85, 'avatar' => '🛡️', 'medalhas' => '🌱'],
    ['id' => 909, 'nome' => 'Isabela Duarte', 'serie' => '1º Ano', 'xp' => 60, 'avatar' => '🍀', 'medalhas' => '⭐'],
    ['id' => 910, 'nome' => 'Thiago Mendes', 'serie' => '3º Ano', 'xp' => 45, 'avatar' => '🎮', 'medalhas' => '🌱'],
    ['id' => 911, 'nome' => 'Juliana Ferreira', 'serie' => '2º Ano', 'xp' => 30, 'avatar' => '🎨', 'medalhas' => '⭐'],
    ['id' => 912, 'nome' => 'Enzo Gabriel', 'serie' => '1º Ano', 'xp' => 20, 'avatar' => '🦊', 'medalhas' => '🌱']
];

// Montagem do ranking completo unificado
$ranking = [];
$ids_processados = [];

// 1. Carrega usuários reais do banco
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT id, nome, xp FROM usuarios ORDER BY xp DESC, id ASC LIMIT 20");
        $db_users = $stmt->fetchAll();
        foreach ($db_users as $u) {
            $eh_o_usuario = ($usuario_atual && (int)$u['id'] === (int)$usuario_atual['id']);
            $u_xp = (int)$u['xp'];
            $ranking[] = [
                'id' => (int)$u['id'],
                'nome' => limpar_nome_aluno($u['nome']),
                'serie' => obter_serie_aluno($u['nome'], (int)$u['id']),
                'xp' => $u_xp,
                'avatar' => obter_avatar_aluno($u['nome'], (int)$u['id']),
                'medalhas' => obter_medalhas_aluno($u_xp),
                'is_user' => $eh_o_usuario
            ];
            $ids_processados[] = (int)$u['id'];
        }
    } catch (Exception $e) {}
}

// 2. Garante que o usuário logado está presente com seu XP atualizado
if ($usuario_atual && !in_array((int)$usuario_atual['id'], $ids_processados)) {
    $u_xp = (int)$usuario_atual['xp'];
    $ranking[] = [
        'id' => (int)$usuario_atual['id'],
        'nome' => limpar_nome_aluno($usuario_atual['nome']),
        'serie' => obter_serie_aluno($usuario_atual['nome'], (int)$usuario_atual['id']),
        'xp' => $u_xp,
        'avatar' => obter_avatar_aluno($usuario_atual['nome'], (int)$usuario_atual['id']),
        'medalhas' => obter_medalhas_aluno($u_xp),
        'is_user' => true
    ];
    $ids_processados[] = (int)$usuario_atual['id'];
}

// 3. Complementa com colegas da escola para compor ranking rico
foreach ($colegas_escola as $colega) {
    if (!in_array($colega['id'], $ids_processados)) {
        $ranking[] = [
            'id' => $colega['id'],
            'nome' => $colega['nome'],
            'serie' => $colega['serie'],
            'xp' => $colega['xp'],
            'avatar' => $colega['avatar'],
            'medalhas' => $colega['medalhas'],
            'is_user' => false
        ];
        $ids_processados[] = $colega['id'];
    }
}

// 4. Ordena estritamente por XP decrescente
usort($ranking, function($a, $b) {
    if ($b['xp'] === $a['xp']) {
        return $a['id'] <=> $b['id'];
    }
    return $b['xp'] <=> $a['xp'];
});

// ========================================================
// RF-01: Dados do Duelo no Ranking
// ========================================================
$meu_pos = null;
$meu_idx = null;
$colega_acima = null;
$xp_faltando = 0;

if ($usuario_atual) {
    foreach ($ranking as $index => $item) {
        if (!empty($item['is_user']) || ((int)$item['id'] === (int)$usuario_atual['id'])) {
            $meu_idx = $index;
            $meu_pos = $index + 1;
            if ($index > 0) {
                $colega_acima = $ranking[$index - 1];
                $xp_faltando = max(1, ($colega_acima['xp'] - $item['xp']) + 1);
            }
            break;
        }
    }
}

// Top 3 para o Pódio (RF-02)
$top3 = array_slice($ranking, 0, 3);
$primeiro = $top3[0] ?? null;
$segundo  = $top3[1] ?? null;
$terceiro = $top3[2] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking da Turma - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ====================================================
           RANKING MINIMALISTA "JOVEM ADULTO" (FINTECH / NOTION)
           ==================================================== */
        .ranking-page-header {
            margin-bottom: 20px;
        }

        .ranking-page-header h2 {
            font-size: 1.55rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .ranking-page-header p {
            color: #64748b;
            font-size: 0.92rem;
            line-height: 1.5;
        }

        /* --- RF-01: Painel Unificado (#0f172a / #1e293b) --- */
        .unified-panel {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 26px 30px 22px;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
        }

        .duel-main {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .duel-identity {
            display: flex;
            align-items: center;
            gap: 18px;
            flex: 1;
            min-width: 240px;
        }

        .duel-rank-box {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            padding: 12px 18px;
            text-align: center;
            min-width: 88px;
            flex-shrink: 0;
        }

        .duel-rank-num {
            display: block;
            font-size: 1.55rem;
            font-weight: 800;
            line-height: 1.1;
            color: #ffffff;
            letter-spacing: -0.02em;
        }

        .duel-rank-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
            margin-top: 3px;
        }

        .duel-copy-eyebrow {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            color: #94a3b8;
            margin-bottom: 4px;
        }

        .duel-copy-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.01em;
            margin-bottom: 4px;
        }

        .duel-copy-desc {
            font-size: 0.9rem;
            color: #cbd5e1;
            line-height: 1.45;
            margin: 0;
        }

        .duel-copy-desc strong {
            color: #ffffff;
        }

        .duel-highlight {
            color: #4ade80;
            font-weight: 700;
        }

        .duel-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-panel-primary {
            background-color: #22c55e;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.88rem;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .btn-panel-primary:hover {
            background-color: #16a34a;
            transform: translateY(-1px);
        }

        .btn-panel-secondary {
            background-color: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            font-weight: 600;
            font-size: 0.88rem;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.14);
            transition: background-color 0.15s ease;
        }

        .btn-panel-secondary:hover {
            background-color: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }

        /* Rodapé interno discreto de Impacto Coletivo */
        .panel-impact-footer {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .impact-metric-inline {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .impact-metric-label {
            font-size: 0.74rem;
            color: #94a3b8;
            font-weight: 600;
        }

        .impact-metric-val {
            font-size: 1.08rem;
            font-weight: 800;
            color: #f8fafc;
            letter-spacing: -0.01em;
        }

        @media (max-width: 680px) {
            .unified-panel {
                padding: 22px 20px 18px;
            }
            .panel-impact-footer {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .impact-metric-inline {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        /* --- RF-02: Pódio Minimalista Top 3 --- */
        .podium-section {
            margin-bottom: 24px;
        }

        .section-heading {
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            margin-bottom: 12px;
        }

        .podium-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            align-items: end;
        }

        @media (max-width: 700px) {
            .podium-grid {
                grid-template-columns: 1fr;
                align-items: stretch;
            }
        }

        .podium-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .podium-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
        }

        .podium-card.ouro {
            border-top: 3px solid #f59e0b;
            padding-top: 26px;
            padding-bottom: 24px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
        }

        .podium-card.prata {
            border-top: 3px solid #94a3b8;
        }

        .podium-card.bronze {
            border-top: 3px solid #c27803;
        }

        .podium-top-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .podium-medal {
            font-size: 1.25rem;
            line-height: 1;
        }

        .podium-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }

        .podium-card.ouro .podium-avatar {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }

        .podium-name-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            max-width: 100%;
            margin-bottom: 2px;
        }

        .podium-name {
            font-size: 0.96rem;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .podium-serie {
            font-size: 0.78rem;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .podium-level {
            font-size: 0.76rem;
            color: #475569;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 3px 10px;
            font-weight: 600;
            margin-bottom: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .podium-xp {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.01em;
        }

        /* --- RF-03: Pill Switcher + Tabela Enxuta (4 Colunas) --- */
        .ranking-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }

        .pill-switcher {
            display: inline-flex;
            background: #e2e8f0;
            padding: 4px;
            border-radius: 10px;
            gap: 4px;
            flex-wrap: wrap;
        }

        .pill-btn {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.84rem;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 7px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pill-btn:hover {
            color: #0f172a;
        }

        .pill-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
        }

        .ranking-table-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .ranking-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .ranking-table th {
            background-color: #f8fafc;
            padding: 12px 18px;
            font-size: 0.74rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
        }

        .ranking-table td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
            color: #334155;
            vertical-align: middle;
        }

        .ranking-table tbody tr:last-child td {
            border-bottom: none;
        }

        .ranking-linha {
            transition: background-color 0.12s ease;
        }

        .ranking-linha:hover {
            background-color: #f8fafc;
        }

        .ranking-linha.atual {
            background-color: #f0fdf4 !important;
            border-left: 3px solid #22c55e;
        }

        .posicao-badge {
            font-weight: 700;
            color: #475569;
            font-size: 0.92rem;
            display: inline-block;
            min-width: 28px;
            text-align: center;
        }

        .student-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .student-meta {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .student-name-line {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .student-name {
            font-weight: 600;
            color: #0f172a;
        }

        .ranking-linha.atual .student-name {
            font-weight: 700;
        }

        .student-serie {
            font-size: 0.76rem;
            color: #64748b;
            font-weight: 500;
        }

        .badge-voce {
            font-size: 0.68rem;
            background: #dcfce7;
            color: #166534;
            padding: 2px 7px;
            border-radius: 999px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .nivel-tag {
            font-size: 0.82rem;
            color: #475569;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .xp-destaque {
            font-weight: 700;
            color: #0f172a;
            font-size: 0.92rem;
            font-variant-numeric: tabular-nums;
        }

        /* --- RF-04: Guia Retrátil "Como funciona a pontuação XP" --- */
        .xp-guide-details {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-bottom: 24px;
            overflow: hidden;
        }

        .xp-guide-summary {
            list-style: none;
            cursor: pointer;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.92rem;
            font-weight: 700;
            color: #0f172a;
            user-select: none;
            transition: background-color 0.15s ease;
        }

        .xp-guide-summary::-webkit-details-marker {
            display: none;
        }

        .xp-guide-summary:hover {
            background-color: #f8fafc;
        }

        .xp-guide-chevron {
            font-size: 0.78rem;
            color: #64748b;
            transition: transform 0.2s ease;
        }

        .xp-guide-details[open] .xp-guide-chevron {
            transform: rotate(180deg);
        }

        .xp-guide-body {
            padding: 0 20px 20px;
            border-top: 1px solid #f1f5f9;
        }

        .xp-guide-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 10px;
            margin-top: 14px;
        }

        .xp-guide-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            font-size: 0.85rem;
            color: #334155;
            text-decoration: none;
            transition: border-color 0.15s ease;
        }

        .xp-guide-row:hover {
            border-color: #cbd5e1;
        }

        .xp-guide-action {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: #1e293b;
        }

        .xp-guide-badge {
            font-size: 0.78rem;
            font-weight: 700;
            color: #166534;
            background: #dcfce7;
            padding: 3px 9px;
            border-radius: 999px;
            white-space: nowrap;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <div class="ranking-page-header">
            <h2>Ranking da Turma</h2>
            <p>Acompanhe sua posição na escola, compare seu progresso por série e ganhe XP com decisões financeiras reais.</p>
        </div>

        <!-- ========================================================
             RF-01: PAINEL UNIFICADO (#0f172a / #1e293b)
             ======================================================== -->
        <section class="unified-panel">
            <?php if ($usuario_atual): ?>
                <div class="duel-main">
                    <div class="duel-identity">
                        <div class="duel-rank-box">
                            <span class="duel-rank-num">
                                <?php
                                if ($meu_pos === 1) echo '🥇 1º';
                                elseif ($meu_pos === 2) echo '🥈 2º';
                                elseif ($meu_pos === 3) echo '🥉 3º';
                                else echo '#' . (int)$meu_pos;
                                ?>
                            </span>
                            <span class="duel-rank-label">Posição</span>
                        </div>

                        <div>
                            <div class="duel-copy-eyebrow">Seu duelo no ranking</div>
                            <?php if ($meu_pos === 1): ?>
                                <h3 class="duel-copy-title">Liderança geral, <?php echo htmlspecialchars(explode(' ', $usuario_atual['nome'])[0], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="duel-copy-desc">
                                    Você está no topo com <strong><?php echo (int)$usuario_atual['xp']; ?> XP</strong>
                                    (<?php echo $nivel_info['badge'] . ' ' . htmlspecialchars($nivel_info['titulo'], ENT_QUOTES, 'UTF-8'); ?>).
                                    Continue concluindo quizzes e aportes para manter a posição.
                                </p>
                            <?php else: ?>
                                <h3 class="duel-copy-title"><?php echo (int)$usuario_atual['xp']; ?> XP acumulados</h3>
                                <p class="duel-copy-desc">
                                    Faltam <span class="duel-highlight"><?php echo (int)$xp_faltando; ?> XP</span>
                                    para ultrapassar <strong><?php echo htmlspecialchars($colega_acima['nome'] ?? 'o colega acima', ENT_QUOTES, 'UTF-8'); ?></strong>
                                    (#<?php echo (int)($meu_pos - 1); ?>) na classificação.
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="duel-actions">
                        <a href="quizzes.php" class="btn-panel-primary">Subir no ranking &rarr;</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="duel-main">
                    <div class="duel-identity">
                        <div class="duel-rank-box">
                            <span class="duel-rank-num">Top</span>
                            <span class="duel-rank-label">Escola</span>
                        </div>
                        <div>
                            <div class="duel-copy-eyebrow">Classificação estudantil</div>
                            <h3 class="duel-copy-title">Entre na disputa pelo pódio</h3>
                            <p class="duel-copy-desc">
                                Acesse sua conta ou cadastre-se para pontuar nos quizzes, registrar metas e acompanhar sua posição entre as turmas.
                            </p>
                        </div>
                    </div>
                    <div class="duel-actions">
                        <a href="login.php" class="btn-panel-primary">Entrar</a>
                        <a href="cadastro.php" class="btn-panel-secondary">Criar conta</a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="panel-impact-footer">
                <div class="impact-metric-inline">
                    <span class="impact-metric-label">Total poupado pela escola</span>
                    <span class="impact-metric-val">R$ <?php echo number_format($impacto_poupado, 2, ',', '.'); ?></span>
                </div>
                <div class="impact-metric-inline">
                    <span class="impact-metric-label">Quizzes concluídos</span>
                    <span class="impact-metric-val"><?php echo number_format($impacto_quizzes, 0, ',', '.'); ?></span>
                </div>
                <div class="impact-metric-inline">
                    <span class="impact-metric-label">Metas realizadas</span>
                    <span class="impact-metric-val"><?php echo number_format($impacto_metas, 0, ',', '.'); ?></span>
                </div>
            </div>
        </section>

        <!-- ========================================================
             RF-02: PÓDIO MINIMALISTA TOP 3
             ======================================================== -->
        <?php if ($primeiro && $segundo && $terceiro):
            $nivel_1 = calcular_nivel($primeiro['xp']);
            $nivel_2 = calcular_nivel($segundo['xp']);
            $nivel_3 = calcular_nivel($terceiro['xp']);
        ?>
        <section class="podium-section">
            <div class="section-heading">Pódio Geral</div>

            <div class="podium-grid">
                <!-- 2º Lugar (Prata) -->
                <div class="podium-card prata">
                    <div class="podium-top-row">
                        <span class="podium-medal">🥈</span>
                        <div class="podium-avatar"><?php echo $segundo['avatar']; ?></div>
                    </div>
                    <div class="podium-name-row">
                        <span class="podium-name" title="<?php echo htmlspecialchars($segundo['nome'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($segundo['nome'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <?php if (!empty($segundo['is_user'])): ?>
                            <span class="badge-voce">Você</span>
                        <?php endif; ?>
                    </div>
                    <div class="podium-serie"><?php echo htmlspecialchars($segundo['serie'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="podium-level">
                        <span><?php echo $nivel_2['badge']; ?></span>
                        <span><?php echo htmlspecialchars($nivel_2['titulo'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <div class="podium-xp"><?php echo (int)$segundo['xp']; ?> XP</div>
                </div>

                <!-- 1º Lugar (Ouro) -->
                <div class="podium-card ouro">
                    <div class="podium-top-row">
                        <span class="podium-medal">🥇</span>
                        <div class="podium-avatar"><?php echo $primeiro['avatar']; ?></div>
                    </div>
                    <div class="podium-name-row">
                        <span class="podium-name" title="<?php echo htmlspecialchars($primeiro['nome'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($primeiro['nome'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <?php if (!empty($primeiro['is_user'])): ?>
                            <span class="badge-voce">Você</span>
                        <?php endif; ?>
                    </div>
                    <div class="podium-serie"><?php echo htmlspecialchars($primeiro['serie'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="podium-level">
                        <span><?php echo $nivel_1['badge']; ?></span>
                        <span><?php echo htmlspecialchars($nivel_1['titulo'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <div class="podium-xp"><?php echo (int)$primeiro['xp']; ?> XP</div>
                </div>

                <!-- 3º Lugar (Bronze) -->
                <div class="podium-card bronze">
                    <div class="podium-top-row">
                        <span class="podium-medal">🥉</span>
                        <div class="podium-avatar"><?php echo $terceiro['avatar']; ?></div>
                    </div>
                    <div class="podium-name-row">
                        <span class="podium-name" title="<?php echo htmlspecialchars($terceiro['nome'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($terceiro['nome'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <?php if (!empty($terceiro['is_user'])): ?>
                            <span class="badge-voce">Você</span>
                        <?php endif; ?>
                    </div>
                    <div class="podium-serie"><?php echo htmlspecialchars($terceiro['serie'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="podium-level">
                        <span><?php echo $nivel_3['badge']; ?></span>
                        <span><?php echo htmlspecialchars($nivel_3['titulo'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <div class="podium-xp"><?php echo (int)$terceiro['xp']; ?> XP</div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- ========================================================
             RF-03: PILL SWITCHER POR SÉRIE + TABELA ENXUTA (4 COLUNAS)
             ======================================================== -->
        <div class="ranking-toolbar">
            <div class="section-heading" style="margin-bottom: 0;">Classificação Completa</div>
            <div class="pill-switcher" role="tablist" aria-label="Filtrar por série">
                <button type="button" class="pill-btn active" data-serie="todos" onclick="filtrarSerie('todos', this)">Geral</button>
                <button type="button" class="pill-btn" data-serie="1º Ano" onclick="filtrarSerie('1º Ano', this)">1º Ano</button>
                <button type="button" class="pill-btn" data-serie="2º Ano" onclick="filtrarSerie('2º Ano', this)">2º Ano</button>
                <button type="button" class="pill-btn" data-serie="3º Ano" onclick="filtrarSerie('3º Ano', this)">3º Ano</button>
            </div>
        </div>

        <section class="ranking-table-card">
            <div class="table-responsive">
                <table class="ranking-table" id="tabela-ranking">
                    <thead>
                        <tr>
                            <th style="width: 78px; text-align: center;">Posição</th>
                            <th>Estudante</th>
                            <th>Nível</th>
                            <th style="text-align: right; width: 120px;">XP Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $pos = 1;
                        foreach ($ranking as $aluno):
                            $eh_atual = !empty($aluno['is_user']);
                            $aluno_nivel = calcular_nivel($aluno['xp']);
                        ?>
                            <tr class="ranking-linha <?php echo $eh_atual ? 'atual' : ''; ?>" data-serie="<?php echo htmlspecialchars($aluno['serie'], ENT_QUOTES, 'UTF-8'); ?>">
                                <td style="text-align: center;">
                                    <span class="posicao-badge">
                                        <?php
                                        if ($pos === 1) echo '🥇';
                                        elseif ($pos === 2) echo '🥈';
                                        elseif ($pos === 3) echo '🥉';
                                        else echo '#' . $pos;
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="student-cell">
                                        <div class="student-avatar"><?php echo $aluno['avatar']; ?></div>
                                        <div class="student-meta">
                                            <div class="student-name-line">
                                                <span class="student-name"><?php echo htmlspecialchars($aluno['nome'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                <?php if ($eh_atual): ?>
                                                    <span class="badge-voce">Você</span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="student-serie"><?php echo htmlspecialchars($aluno['serie'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="nivel-tag">
                                        <span><?php echo $aluno_nivel['badge']; ?></span>
                                        <span><?php echo htmlspecialchars($aluno_nivel['titulo'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <span class="xp-destaque"><?php echo (int)$aluno['xp']; ?> XP</span>
                                </td>
                            </tr>
                        <?php
                            $pos++;
                        endforeach;
                        ?>
                        <tr id="ranking-vazio" style="display: none;">
                            <td colspan="4" style="text-align: center; padding: 32px; color: #64748b;">
                                Nenhum estudante encontrado para esta série.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ========================================================
             RF-04: GUIA RETRÁTIL "COMO FUNCIONA A PONTUAÇÃO XP"
             ======================================================== -->
        <details class="xp-guide-details">
            <summary class="xp-guide-summary">
                <span>Como funciona a pontuação XP</span>
                <span class="xp-guide-chevron">▼</span>
            </summary>
            <div class="xp-guide-body">
                <div class="xp-guide-list">
                    <a href="quizzes.php" class="xp-guide-row">
                        <span class="xp-guide-action"><span>🏆</span> Quizzes</span>
                        <span class="xp-guide-badge">+20 a +35 XP</span>
                    </a>
                    <a href="negocios.php" class="xp-guide-row">
                        <span class="xp-guide-action"><span>💼</span> Publicar na Vitrine Empreendedora</span>
                        <span class="xp-guide-badge">+25 XP</span>
                    </a>
                    <a href="metas.php" class="xp-guide-row">
                        <span class="xp-guide-action"><span>🎯</span> Criar nova meta</span>
                        <span class="xp-guide-badge">+20 XP</span>
                    </a>
                    <a href="metas.php" class="xp-guide-row">
                        <span class="xp-guide-action"><span>💰</span> Registrar aporte em meta</span>
                        <span class="xp-guide-badge">+15 XP</span>
                    </a>
                    <a href="dicas.php" class="xp-guide-row">
                        <span class="xp-guide-action"><span>💡</span> Concluir guia financeiro</span>
                        <span class="xp-guide-badge">+10 XP</span>
                    </a>
                    <a href="cadastro.php" class="xp-guide-row">
                        <span class="xp-guide-action"><span>✨</span> Criar conta no PoupApp</span>
                        <span class="xp-guide-badge">+10 XP</span>
                    </a>
                </div>
            </div>
        </details>

    </div>

    <!-- Script de Filtragem Client-Side Instantânea (RF-03) -->
    <script>
        function filtrarSerie(serie, botaoClicado) {
            document.querySelectorAll('.pill-btn').forEach(function(btn) {
                btn.classList.remove('active');
            });
            botaoClicado.classList.add('active');

            var linhas = document.querySelectorAll('.ranking-linha');
            var contagemVisivel = 0;

            linhas.forEach(function(linha) {
                var serieLinha = linha.getAttribute('data-serie');
                var badgePosicao = linha.querySelector('.posicao-badge');

                if (serie === 'todos' || serieLinha === serie) {
                    linha.style.display = '';
                    contagemVisivel++;

                    if (badgePosicao) {
                        if (contagemVisivel === 1) badgePosicao.textContent = '🥇';
                        else if (contagemVisivel === 2) badgePosicao.textContent = '🥈';
                        else if (contagemVisivel === 3) badgePosicao.textContent = '🥉';
                        else badgePosicao.textContent = '#' + contagemVisivel;
                    }
                } else {
                    linha.style.display = 'none';
                }
            });

            var linhaVazia = document.getElementById('ranking-vazio');
            if (linhaVazia) {
                linhaVazia.style.display = (contagemVisivel === 0) ? '' : 'none';
            }
        }
    </script>

</body>
</html>
