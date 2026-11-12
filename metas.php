<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

$msg_sucesso = '';
$msg_erro = '';

// Inicialização de metas na sessão para modo visitante
if (!isset($_SESSION['guest_metas'])) {
    $_SESSION['guest_metas'] = [
        [
            'id' => 1,
            'nome' => 'Tênis Novo ou Celular',
            'valor_total' => 350.00,
            'valor_guardado' => 120.00,
            'aporte_mensal' => 50.00
        ]
    ];
}
if (!isset($_SESSION['aportes'])) {
    $_SESSION['aportes'] = [
        1 => [
            [
                'meta_id' => 1,
                'valor' => 120.00,
                'criado_em' => date('Y-m-d H:i:s', strtotime('-2 days'))
            ]
        ]
    ];
}

// 1. Processamento de Aporte ou Nova Meta
if (($_SERVER["REQUEST_METHOD"] ?? '') === "POST") {
    $acao = $_POST['acao'] ?? 'atualizar';

    if ($acao === 'aporte') {
        $meta_id = (int)($_POST['meta_id'] ?? 0);
        $novo_aporte = floatval($_POST['novo_aporte'] ?? 0);
        if ($novo_aporte <= 0 && isset($_POST['aporte_rapido'])) {
            $novo_aporte = floatval($_POST['aporte_rapido']);
        }

        if ($novo_aporte > 0) {
            $data_agora = date('Y-m-d H:i:s');
            if ($pdo && $usuario_id) {
                // Atualiza no banco
                $stmt = $pdo->prepare("UPDATE metas SET valor_guardado = valor_guardado + ? WHERE id = ? AND usuario_id = ?");
                $stmt->execute([$novo_aporte, $meta_id, $usuario_id]);

                // Insere registro no histórico de aportes
                $stmt_ap = $pdo->prepare("INSERT INTO aportes (meta_id, valor, criado_em) VALUES (?, ?, ?)");
                $stmt_ap->execute([$meta_id, $novo_aporte, $data_agora]);

                // Bônus de XP pelo hábito de poupar
                $stmt_xp = $pdo->prepare("UPDATE usuarios SET xp = xp + 15 WHERE id = ?");
                $stmt_xp->execute([$usuario_id]);
                $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + 15;
            } else {
                // Atualiza na sessão
                foreach ($_SESSION['guest_metas'] as &$m) {
                    if ($m['id'] == $meta_id) {
                        $m['valor_guardado'] += $novo_aporte;
                        break;
                    }
                }
                if (!isset($_SESSION['aportes'])) {
                    $_SESSION['aportes'] = [];
                }
                if (!isset($_SESSION['aportes'][$meta_id])) {
                    $_SESSION['aportes'][$meta_id] = [];
                }
                $_SESSION['aportes'][$meta_id][] = [
                    'meta_id' => $meta_id,
                    'valor' => $novo_aporte,
                    'criado_em' => $data_agora
                ];
                $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + 15;
            }
            $msg_sucesso = "🎉 Parabéns! Você guardou R$ " . number_format($novo_aporte, 2, ',', '.') . " e ganhou +15 XP!";
        } else {
            $msg_erro = "Informe um valor de aporte maior que zero.";
        }
    } elseif ($acao === 'criar_meta') {
        $nome_nova = trim($_POST['nome_meta'] ?? '');
        $total_novo = floatval($_POST['valor_total'] ?? 0);
        $aporte_mensal_novo = floatval($_POST['aporte_mensal'] ?? 0);
        $inicial = floatval($_POST['valor_inicial'] ?? 0);

        if (!empty($nome_nova) && $total_novo > 0) {
            $data_agora = date('Y-m-d H:i:s');
            if ($pdo && $usuario_id) {
                $stmt = $pdo->prepare("INSERT INTO metas (usuario_id, nome, valor_total, valor_guardado, aporte_mensal) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$usuario_id, $nome_nova, $total_novo, $inicial, $aporte_mensal_novo]);
                $nova_meta_id = (int)$pdo->lastInsertId();

                if ($inicial > 0 && $nova_meta_id) {
                    $stmt_ap = $pdo->prepare("INSERT INTO aportes (meta_id, valor, criado_em) VALUES (?, ?, ?)");
                    $stmt_ap->execute([$nova_meta_id, $inicial, $data_agora]);
                }

                // XP por planejar meta
                $stmt_xp = $pdo->prepare("UPDATE usuarios SET xp = xp + 20 WHERE id = ?");
                $stmt_xp->execute([$usuario_id]);
                $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + 20;
            } else {
                $novo_id = count($_SESSION['guest_metas']) + 1;
                $_SESSION['guest_metas'][] = [
                    'id' => $novo_id,
                    'nome' => $nome_nova,
                    'valor_total' => $total_novo,
                    'valor_guardado' => $inicial,
                    'aporte_mensal' => $aporte_mensal_novo
                ];
                if ($inicial > 0) {
                    if (!isset($_SESSION['aportes'])) {
                        $_SESSION['aportes'] = [];
                    }
                    if (!isset($_SESSION['aportes'][$novo_id])) {
                        $_SESSION['aportes'][$novo_id] = [];
                    }
                    $_SESSION['aportes'][$novo_id][] = [
                        'meta_id' => $novo_id,
                        'valor' => $inicial,
                        'criado_em' => $data_agora
                    ];
                }
                $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + 20;
            }
            $msg_sucesso = "🎯 Nova meta \"$nome_nova\" criada com sucesso! (+20 XP)";
        } else {
            $msg_erro = "Preencha o nome da meta e o valor total desejado.";
        }
    }
}

// 2. Busca as metas existentes e histórico de aportes
$lista_metas = [];
$aportes_por_meta = [];

if ($pdo && $usuario_id) {
    $stmt = $pdo->prepare("SELECT * FROM metas WHERE usuario_id = ? ORDER BY id DESC");
    $stmt->execute([$usuario_id]);
    $lista_metas = $stmt->fetchAll();

    // Se usuário não tiver nenhuma meta cadastrada ainda, cria a inicial
    if (empty($lista_metas)) {
        $stmt_init = $pdo->prepare("INSERT INTO metas (usuario_id, nome, valor_total, valor_guardado, aporte_mensal) VALUES (?, ?, ?, ?, ?)");
        $stmt_init->execute([$usuario_id, 'Reserva de Emergência / Celular', 350.00, 120.00, 40.00]);
        $initial_id = (int)$pdo->lastInsertId();
        if ($initial_id) {
            try {
                $stmt_ap = $pdo->prepare("INSERT INTO aportes (meta_id, valor, criado_em) VALUES (?, ?, ?)");
                $stmt_ap->execute([$initial_id, 120.00, date('Y-m-d H:i:s')]);
            } catch (Exception $e) {}
        }

        $stmt->execute([$usuario_id]);
        $lista_metas = $stmt->fetchAll();
    }

    if (!empty($lista_metas)) {
        $meta_ids = array_column($lista_metas, 'id');
        if (!empty($meta_ids)) {
            try {
                $in = implode(',', array_fill(0, count($meta_ids), '?'));
                $stmt_aportes = $pdo->prepare("SELECT * FROM aportes WHERE meta_id IN ($in) ORDER BY criado_em DESC, id DESC");
                $stmt_aportes->execute($meta_ids);
                $todos_aportes = $stmt_aportes->fetchAll();
                foreach ($todos_aportes as $ap) {
                    $aportes_por_meta[$ap['meta_id']][] = $ap;
                }
            } catch (Exception $e) {
                $aportes_por_meta = [];
            }
        }
    }
} else {
    $lista_metas = $_SESSION['guest_metas'];
    $aportes_por_meta = $_SESSION['aportes'] ?? [];
}

// Métricas de Resumo Global (RF-01 e Conquistas)
$total_acumulado_todas = 0;
$total_alvo_todas = 0;
$metas_ativas = 0;
$metas_concluidas = 0;

foreach ($lista_metas as $m) {
    $vg = (float)$m['valor_guardado'];
    $vt = (float)$m['valor_total'];
    $total_acumulado_todas += $vg;
    $total_alvo_todas += $vt;
    if ($vt > 0 && $vg >= $vt) {
        $metas_concluidas++;
    } else {
        $metas_ativas++;
    }
}

$percentual_global = $total_alvo_todas > 0 ? ($total_acumulado_todas / $total_alvo_todas) * 100 : 0;
if ($percentual_global > 100) {
    $percentual_global = 100;
}

$tem_concluida = ($metas_concluidas > 0);

$conquistas_desbloqueadas = 0;
if ($total_acumulado_todas >= 10) $conquistas_desbloqueadas++;
if ($total_acumulado_todas >= 100) $conquistas_desbloqueadas++;
if (count($lista_metas) >= 2) $conquistas_desbloqueadas++;
if ($tem_concluida) $conquistas_desbloqueadas++;

// Helper para ícones visuais inteligentes por meta
function obter_icone_meta(string $nome): string {
    $n = mb_strtolower($nome, 'UTF-8');
    if (str_contains($n, 'celular') || str_contains($n, 'smartphone') || str_contains($n, 'iphone')) return '📱';
    if (str_contains($n, 'tênis') || str_contains($n, 'tenis') || str_contains($n, 'sapato') || str_contains($n, 'roupa')) return '👟';
    if (str_contains($n, 'viagem') || str_contains($n, 'praia') || str_contains($n, 'formatura') || str_contains($n, 'passeio')) return '✈️';
    if (str_contains($n, 'game') || str_contains($n, 'videogame') || str_contains($n, 'jogo') || str_contains($n, 'ps5') || str_contains($n, 'xbox')) return '🎮';
    if (str_contains($n, 'curso') || str_contains($n, 'livro') || str_contains($n, 'faculdade') || str_contains($n, 'estudo')) return '📚';
    if (str_contains($n, 'carro') || str_contains($n, 'moto') || str_contains($n, 'cnh') || str_contains($n, 'habilitação')) return '🚗';
    if (str_contains($n, 'reserva') || str_contains($n, 'emergência') || str_contains($n, 'cofrinho')) return '🛡️';
    if (str_contains($n, 'computador') || str_contains($n, 'notebook') || str_contains($n, 'pc')) return '💻';
    return '🎯';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Metas - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ========================================================
           DESIGN SYSTEM MINIMALISTA: CAIXINHAS NUBANK / APPLE WALLET
           ======================================================== */
        .msg-box {
            padding: 12px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }
        .msg-sucesso {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .msg-erro {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* RF-01: Painel de Resumo do Cofrinho no Topo */
        .cofrinho-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 20px;
            padding: 24px 28px;
            color: #ffffff;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .cofrinho-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .cofrinho-tag-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .cofrinho-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cofrinho-badge {
            background: rgba(34, 197, 94, 0.16);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.28);
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .cofrinho-total {
            font-size: 2.3rem;
            font-weight: 800;
            color: #f8fafc;
            letter-spacing: -0.03em;
            line-height: 1.1;
            margin: 4px 0 2px 0;
        }

        .cofrinho-sub-metrics {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.86rem;
            color: #cbd5e1;
        }

        .cofrinho-sub-metrics .sep {
            color: #64748b;
        }

        .cofrinho-action {
            display: flex;
            align-items: center;
        }

        .btn-nova-meta-hero {
            background: #22c55e;
            color: #ffffff;
            border: none;
            padding: 11px 22px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.92rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(34, 197, 94, 0.28);
            text-decoration: none;
        }

        .btn-nova-meta-hero:hover {
            background: #16a34a;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(34, 197, 94, 0.38);
        }

        .btn-nova-meta-hero:active {
            transform: translateY(0);
        }

        .cofrinho-global-track {
            width: 100%;
            height: 5px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 999px;
            overflow: hidden;
            margin-top: 10px;
        }

        .cofrinho-global-fill {
            height: 100%;
            background: linear-gradient(90deg, #22c55e 0%, #38bdf8 100%);
            border-radius: 999px;
            transition: width 0.4s ease;
        }

        /* RF-05: Gaveta de Nova Meta Oculta por Padrão */
        .gaveta-meta {
            background: #ffffff;
            border-radius: 16px;
            padding: 22px 24px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
            margin-bottom: 24px;
            transition: all 0.3s ease;
        }

        .gaveta-meta-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .btn-fechar-gaveta {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #64748b;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-fechar-gaveta:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .gaveta-form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
        }

        .gaveta-form-footer {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            margin-top: 6px;
        }

        /* RF-02: Cards de Metas Compactos e Modernos */
        .metas-lista-grid {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 24px;
        }

        .meta-card-compact {
            background: #ffffff;
            border-radius: 16px;
            padding: 18px 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            margin-bottom: 0;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .meta-card-compact:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }

        .meta-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .meta-card-title-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .meta-card-icon {
            font-size: 1.35rem;
            width: 36px;
            height: 36px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .meta-card-title {
            font-size: 1.12rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.25;
        }

        .meta-pct-badge {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            font-size: 0.8rem;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: -0.01em;
        }

        .meta-pct-badge.pct-100 {
            background: #22c55e;
            color: #ffffff;
            border-color: #22c55e;
        }

        .meta-values-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            font-size: 0.92rem;
            margin-bottom: 6px;
            flex-wrap: wrap;
            gap: 4px;
        }

        .meta-val-current strong {
            font-size: 1.18rem;
            color: #0f172a;
            font-weight: 800;
        }

        .meta-val-total {
            color: #64748b;
            font-size: 0.84rem;
            margin-left: 4px;
        }

        .meta-val-remaining {
            font-size: 0.82rem;
            color: #64748b;
        }

        /* Barra fina de 6px */
        .meta-progress-track {
            background: #e2e8f0;
            height: 6px;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .meta-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #22c55e 0%, #0284c7 100%);
            border-radius: 999px;
            transition: width 0.4s ease;
        }

        /* Previsão em 1 linha sutil */
        .meta-previsao-row {
            font-size: 0.84rem;
            color: #475569;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .previsao-concluida {
            color: #15803d;
            font-weight: 600;
        }

        /* RF-03: Formulário de Aporte Ágil */
        .meta-aporte-wrapper {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 12px;
            margin-bottom: 10px;
        }

        .form-aporte-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .aporte-quick-label {
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.02em;
        }

        .aporte-quick-pills {
            display: flex;
            gap: 6px;
        }

        .btn-quick-pill {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-quick-pill:hover {
            background: #f1f5f9;
            border-color: #22c55e;
            color: #15803d;
        }

        .aporte-input-group {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-left: auto;
        }

        .aporte-currency {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 600;
        }

        .aporte-input-field {
            width: 95px;
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.84rem;
            outline: none;
            transition: border-color 0.2s;
            background: #ffffff;
        }

        .aporte-input-field:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.15);
        }

        .btn-aporte-submit {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: background 0.15s ease;
        }

        .btn-aporte-submit:hover {
            background: #1e293b;
        }

        .xp-mini {
            background: #fef08a;
            color: #854d0e;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 800;
        }

        /* RF-04: Extrato de Depósitos Retraído por Padrão */
        .extrato-details {
            border-top: 1px dashed #e2e8f0;
            padding-top: 8px;
        }

        .extrato-summary {
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            font-size: 0.82rem;
            color: #64748b;
            user-select: none;
            outline: none;
            transition: color 0.15s;
        }

        .extrato-summary::-webkit-details-marker {
            display: none;
        }

        .extrato-summary:hover {
            color: #0f172a;
        }

        .extrato-summary-title {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }

        .extrato-summary-toggle {
            font-size: 0.75rem;
            color: #94a3b8;
        }

        .extrato-content {
            margin-top: 8px;
        }

        .extrato-empty {
            font-size: 0.8rem;
            color: #94a3b8;
            font-style: italic;
            margin: 4px 0;
        }

        .extrato-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: 180px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .extrato-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 10px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 6px;
            font-size: 0.8rem;
        }

        .extrato-date {
            color: #64748b;
            font-size: 0.78rem;
        }

        .extrato-val {
            color: #15803d;
            background: #dcfce7;
            padding: 1px 6px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.78rem;
        }

        /* RF-06: Seção de Conquistas em Chips Horizontais */
        .conquistas-chips-section {
            background: #ffffff;
            border-radius: 14px;
            padding: 16px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
            margin-bottom: 24px;
        }

        .conquistas-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .conquistas-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 0;
        }

        .conquistas-counter {
            font-size: 0.78rem;
            color: #64748b;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 999px;
            font-weight: 600;
        }

        .conquistas-chips-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .chip-conquista {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.82rem;
            transition: all 0.15s ease;
            cursor: default;
        }

        .chip-conquista.desbloqueado {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            font-weight: 600;
        }

        .chip-conquista.bloqueado {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            color: #94a3b8;
            opacity: 0.65;
        }

        .chip-icon {
            font-size: 1rem;
        }

        .chip-check {
            font-size: 0.72rem;
            background: #22c55e;
            color: #ffffff;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 2px;
        }

        /* Responsividade */
        @media (max-width: 640px) {
            .cofrinho-hero {
                padding: 20px;
            }
            .cofrinho-total {
                font-size: 1.85rem;
            }
            .meta-card-compact {
                padding: 14px 16px;
            }
            .aporte-input-group {
                margin-left: 0;
                width: 100%;
                justify-content: space-between;
            }
            .aporte-input-field {
                flex: 1;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <?php if ($msg_sucesso): ?>
            <div class="msg-box msg-sucesso"><?php echo $msg_sucesso; ?></div>
        <?php endif; ?>

        <?php if ($msg_erro): ?>
            <div class="msg-box msg-erro"><?php echo $msg_erro; ?></div>
        <?php endif; ?>

        <!-- RF-01: Painel de Resumo do Cofrinho no Topo -->
        <section class="cofrinho-hero">
            <div class="cofrinho-info" style="flex: 1; min-width: 240px;">
                <div class="cofrinho-tag-row">
                    <span class="cofrinho-title">🐷 Cofrinho &amp; Caixinhas</span>
                    <span class="cofrinho-badge"><?php echo number_format($percentual_global, 0, ',', '.'); ?>% guardado</span>
                </div>
                <div class="cofrinho-total">
                    R$ <?php echo number_format($total_acumulado_todas, 2, ',', '.'); ?>
                </div>
                <div class="cofrinho-sub-metrics">
                    <span>🎯 <strong><?php echo $metas_ativas; ?></strong> <?php echo $metas_ativas === 1 ? 'meta ativa' : 'metas ativas'; ?></span>
                    <span class="sep">•</span>
                    <span>Total alvo: <strong>R$ <?php echo number_format($total_alvo_todas, 2, ',', '.'); ?></strong></span>
                </div>
                <div class="cofrinho-global-track">
                    <div class="cofrinho-global-fill" style="width: <?php echo $percentual_global; ?>%;"></div>
                </div>
            </div>

            <div class="cofrinho-action">
                <button type="button" class="btn-nova-meta-hero" onclick="toggleGavetaMeta()">
                    <span style="font-size: 1.1rem; line-height: 1;">+</span> Nova Meta
                </button>
            </div>
        </section>

        <!-- RF-05: Gaveta de "Criar Nova Meta" (Oculta por padrão) -->
        <section id="gaveta-nova-meta" class="gaveta-meta" style="<?php echo ($msg_erro && ($_POST['acao'] ?? '') === 'criar_meta') ? 'display: block;' : 'display: none;'; ?>">
            <div class="gaveta-meta-header">
                <div>
                    <h3 style="color: #0f172a; margin: 0; font-size: 1.2rem; font-weight: 700;">✨ Nova Meta Financeira</h3>
                    <p style="color: #64748b; font-size: 0.85rem; margin: 3px 0 0 0;">Defina o objetivo que você deseja conquistar e comece a poupar.</p>
                </div>
                <button type="button" class="btn-fechar-gaveta" onclick="toggleGavetaMeta()">✕ Fechar</button>
            </div>

            <form method="POST" action="metas.php" class="gaveta-form-grid">
                <input type="hidden" name="acao" value="criar_meta">

                <div class="form-group">
                    <label for="nome_meta">Nome do Objetivo</label>
                    <input type="text" id="nome_meta" name="nome_meta" placeholder="Ex: Viagem de Formatura" required>
                </div>

                <div class="form-group">
                    <label for="valor_total">Valor Total Necessário (R$)</label>
                    <input type="number" step="1" min="10" id="valor_total" name="valor_total" placeholder="Ex: 500,00" required>
                </div>

                <div class="form-group">
                    <label for="valor_inicial">Já tem algum valor guardado? (R$)</label>
                    <input type="number" step="1" min="0" id="valor_inicial" name="valor_inicial" placeholder="Ex: 0,00">
                </div>

                <div class="form-group">
                    <label for="aporte_mensal">Quanto planeja guardar por mês? (R$)</label>
                    <input type="number" step="1" min="5" id="aporte_mensal" name="aporte_mensal" placeholder="Ex: 50,00" required>
                </div>

                <div class="gaveta-form-footer">
                    <button type="submit" class="btn-primary" style="padding: 11px 22px; font-size: 0.92rem;">
                        🚀 Salvar Meta e Ganhar +20 XP
                    </button>
                </div>
            </form>
        </section>

        <!-- RF-02: Cards de Metas Compactos e Modernos -->
        <div class="metas-lista-grid">
            <?php foreach ($lista_metas as $meta): 
                $nome = htmlspecialchars($meta['nome']);
                $icone = obter_icone_meta($meta['nome']);
                $v_total = (float)$meta['valor_total'];
                $v_guardado = (float)$meta['valor_guardado'];
                $v_mensal = (float)$meta['aporte_mensal'];

                $percentual = $v_total > 0 ? ($v_guardado / $v_total) * 100 : 0;
                if ($percentual > 100) $percentual = 100;

                $restante = max(0, $v_total - $v_guardado);
                $meses_faltantes = ($v_mensal > 0 && $restante > 0) ? ceil($restante / $v_mensal) : 0;

                $meta_id = $meta['id'];
                $historico = $aportes_por_meta[$meta_id] ?? [];
                if (!empty($historico) && !($pdo && $usuario_id)) {
                    $historico = array_reverse($historico);
                }
                $total_aportes_meta = count($historico);
            ?>
                <article class="meta-card meta-card-compact">
                    <!-- Topo do Card -->
                    <div class="meta-card-top">
                        <div class="meta-card-title-group">
                            <span class="meta-card-icon"><?php echo $icone; ?></span>
                            <div>
                                <h3 class="meta-card-title"><?php echo $nome; ?></h3>
                            </div>
                        </div>
                        <span class="meta-pct-badge <?php echo ($percentual >= 100) ? 'pct-100' : ''; ?>">
                            <?php echo number_format($percentual, 1, ',', '.'); ?>%
                        </span>
                    </div>

                    <!-- Linha de Valores -->
                    <div class="meta-values-row">
                        <div class="meta-val-current">
                            <strong>R$ <?php echo number_format($v_guardado, 2, ',', '.'); ?></strong>
                            <span class="meta-val-total">de R$ <?php echo number_format($v_total, 2, ',', '.'); ?></span>
                        </div>
                        <div class="meta-val-remaining">
                            <?php if ($restante > 0): ?>
                                <span>Falta <strong>R$ <?php echo number_format($restante, 2, ',', '.'); ?></strong></span>
                            <?php else: ?>
                                <span style="color: #16a34a; font-weight: 700;">Conquistada!</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Barra fina de 6px (RF-02) -->
                    <div class="meta-progress-track">
                        <div class="meta-progress-fill" style="width: <?php echo $percentual; ?>%;"></div>
                    </div>

                    <!-- Previsão em 1 linha sutil (RF-02) -->
                    <div class="meta-previsao-row">
                        <?php if ($restante <= 0): ?>
                            <span class="previsao-concluida">🎉 Meta Conquistada! Você atingiu seu objetivo.</span>
                        <?php else: ?>
                            <span>⏱️ Faltam <strong>R$ <?php echo number_format($restante, 2, ',', '.'); ?></strong> (aprox. <strong><?php echo $meses_faltantes; ?> <?php echo $meses_faltantes == 1 ? 'mês' : 'meses'; ?></strong> a R$ <?php echo number_format($v_mensal, 2, ',', '.'); ?>/mês)</span>
                        <?php endif; ?>
                    </div>

                    <!-- RF-03: Formulário de Aporte Rápido de 1 Clique -->
                    <?php if ($restante > 0): ?>
                    <div class="meta-aporte-wrapper">
                        <form method="POST" action="metas.php" id="form-aporte-<?php echo $meta['id']; ?>" class="form-aporte-row">
                            <input type="hidden" name="acao" value="aporte">
                            <input type="hidden" name="meta_id" value="<?php echo $meta['id']; ?>">

                            <span class="aporte-quick-label">Poupar:</span>

                            <div class="aporte-quick-pills">
                                <button type="button" class="btn-quick-pill" onclick="fazerAporteRapido(<?php echo $meta['id']; ?>, 10)" title="Depositar R$ 10">+ R$ 10</button>
                                <button type="button" class="btn-quick-pill" onclick="fazerAporteRapido(<?php echo $meta['id']; ?>, 20)" title="Depositar R$ 20">+ R$ 20</button>
                            </div>

                            <div class="aporte-input-group">
                                <span class="aporte-currency">R$</span>
                                <input type="number" step="0.50" min="1" id="aporte_<?php echo $meta['id']; ?>" name="novo_aporte" placeholder="Outro" class="aporte-input-field" required>
                                <button type="submit" class="btn-aporte-submit" title="Guardar dinheiro e ganhar +15 XP">
                                    Guardar <span class="xp-mini">+15 XP</span>
                                </button>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>

                    <!-- RF-04: Extrato de Depósitos Retraído por Padrão (Sem 'open') -->
                    <details class="historico-aportes extrato-details">
                        <summary class="extrato-summary">
                            <span class="extrato-summary-title">
                                🕒 Extrato (<?php echo $total_aportes_meta; ?> <?php echo $total_aportes_meta === 1 ? 'depósito' : 'depósitos'; ?>)
                            </span>
                            <span class="extrato-summary-toggle">Ver histórico ▾</span>
                        </summary>
                        <div class="extrato-content">
                            <?php if (empty($historico)): ?>
                                <p class="extrato-empty">Nenhum aporte registrado ainda nesta meta.</p>
                            <?php else: ?>
                                <div class="extrato-list">
                                    <?php foreach ($historico as $ap): 
                                        $data_formatada = !empty($ap['criado_em']) ? date('d/m/Y H:i', strtotime($ap['criado_em'])) : date('d/m/Y H:i');
                                        $valor_formatado = number_format((float)$ap['valor'], 2, ',', '.');
                                    ?>
                                        <div class="extrato-item">
                                            <span class="extrato-date">🕒 <?php echo $data_formatada; ?></span>
                                            <strong class="extrato-val">+ R$ <?php echo $valor_formatado; ?></strong>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </details>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- RF-06: Seção de Conquistas em Chips Horizontais -->
        <section class="badges-section conquistas-chips-section">
            <div class="conquistas-header">
                <h4 class="conquistas-title">🏆 Conquistas da Poupança</h4>
                <span class="conquistas-counter"><?php echo $conquistas_desbloqueadas; ?> de 4 desbloqueadas</span>
            </div>
            <div class="conquistas-chips-bar">
                <div class="chip-conquista <?php echo ($total_acumulado_todas >= 10) ? 'desbloqueado' : 'bloqueado'; ?>" title="<?php echo ($total_acumulado_todas >= 10) ? 'Conquistado! Guardou seus primeiros R$ 10,00' : 'Bloqueado: Guarde seus primeiros R$ 10,00'; ?>">
                    <span class="chip-icon">🌱</span>
                    <span class="chip-text">Primeiro Passo</span>
                    <?php if ($total_acumulado_todas >= 10): ?><span class="chip-check">✔</span><?php endif; ?>
                </div>

                <div class="chip-conquista <?php echo ($total_acumulado_todas >= 100) ? 'desbloqueado' : 'bloqueado'; ?>" title="<?php echo ($total_acumulado_todas >= 100) ? 'Conquistado! Acumulou mais de R$ 100,00 poupados' : 'Bloqueado: Acumule mais de R$ 100,00 poupados'; ?>">
                    <span class="chip-icon">🎯</span>
                    <span class="chip-text">Clube dos 100</span>
                    <?php if ($total_acumulado_todas >= 100): ?><span class="chip-check">✔</span><?php endif; ?>
                </div>

                <div class="chip-conquista <?php echo (count($lista_metas) >= 2) ? 'desbloqueado' : 'bloqueado'; ?>" title="<?php echo (count($lista_metas) >= 2) ? 'Conquistado! Criou 2 ou mais objetivos financeiros' : 'Bloqueado: Crie 2 ou mais objetivos financeiros'; ?>">
                    <span class="chip-icon">📋</span>
                    <span class="chip-text">Visionário</span>
                    <?php if (count($lista_metas) >= 2): ?><span class="chip-check">✔</span><?php endif; ?>
                </div>

                <div class="chip-conquista <?php echo $tem_concluida ? 'desbloqueado' : 'bloqueado'; ?>" title="<?php echo $tem_concluida ? 'Conquistado! Concluiu 100% de uma meta financeira' : 'Bloqueado: Conclua 100% de uma meta financeira'; ?>">
                    <span class="chip-icon">👑</span>
                    <span class="chip-text">Mestre da Poupança</span>
                    <?php if ($tem_concluida): ?><span class="chip-check">✔</span><?php endif; ?>
                </div>
            </div>
        </section>

    </div>

    <script>
        // RF-05: Gaveta de Nova Meta
        function toggleGavetaMeta() {
            var gaveta = document.getElementById('gaveta-nova-meta');
            if (!gaveta) return;
            var isOculta = (gaveta.style.display === 'none' || window.getComputedStyle(gaveta).display === 'none');
            if (isOculta) {
                gaveta.style.display = 'block';
                gaveta.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                setTimeout(function() {
                    var input = document.getElementById('nome_meta');
                    if (input) input.focus();
                }, 120);
            } else {
                gaveta.style.display = 'none';
            }
        }

        // RF-03: Aporte Rápido de 1 Clique
        function fazerAporteRapido(metaId, valor) {
            var form = document.getElementById('form-aporte-' + metaId);
            if (!form) return;
            var input = document.getElementById('aporte_' + metaId);
            if (input) {
                input.value = valor;
            }
            form.submit();
        }
    </script>
</body>
</html>
