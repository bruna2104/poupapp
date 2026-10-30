<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

$msg_sucesso = '';
$msg_erro = '';

// Inicialização de metas na sessão para modo convidado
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
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST['acao'] ?? 'atualizar';

    if ($acao === 'aporte') {
        $meta_id = (int)($_POST['meta_id'] ?? 0);
        $novo_aporte = floatval($_POST['novo_aporte'] ?? 0);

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

// Total geral guardado para desbloqueio de badges
$total_acumulado_todas = 0;
foreach ($lista_metas as $m) {
    $total_acumulado_todas += (float)$m['valor_guardado'];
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
        .msg-box {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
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
        .nova-meta-box {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            border: 1.5px dashed #cbd5e1;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="font-size: 1.8rem; color: #0f172a; margin-bottom: 4px;">🎯 Minhas Metas Financeiras</h2>
                <p style="color: #64748b; font-size: 0.95rem;">Defina o que você quer conquistar e guarde dinheiro com foco!</p>
            </div>
            <a href="#form-nova-meta" class="btn-primary" style="text-decoration: none;">
                ➕ Criar Nova Meta
            </a>
        </div>

        <?php if ($msg_sucesso): ?>
            <div class="msg-box msg-sucesso"><?php echo $msg_sucesso; ?></div>
        <?php endif; ?>

        <?php if ($msg_erro): ?>
            <div class="msg-box msg-erro"><?php echo $msg_erro; ?></div>
        <?php endif; ?>

        <!-- Listagem das Metas do Estudante -->
        <?php foreach ($lista_metas as $meta): 
            $nome = htmlspecialchars($meta['nome']);
            $v_total = (float)$meta['valor_total'];
            $v_guardado = (float)$meta['valor_guardado'];
            $v_mensal = (float)$meta['aporte_mensal'];

            $percentual = $v_total > 0 ? ($v_guardado / $v_total) * 100 : 0;
            if ($percentual > 100) $percentual = 100;

            $restante = max(0, $v_total - $v_guardado);
            $meses_faltantes = ($v_mensal > 0 && $restante > 0) ? ceil($restante / $v_mensal) : 0;
        ?>
            <section class="meta-card">
                <div class="meta-header">
                    <div>
                        <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--azul); letter-spacing: 0.05em;">Objetivo em andamento</span>
                        <h3 style="font-size: 1.4rem; color: #0f172a; margin-top: 2px;">🎯 <?php echo $nome; ?></h3>
                    </div>
                    <span style="background: #e0f2fe; color: #0369a1; padding: 6px 14px; border-radius: 20px; font-weight: 800; font-size: 0.9rem;">
                        <?php echo number_format($percentual, 1, ',', '.'); ?>% Concluído
                    </span>
                </div>

                <!-- Barra de Progresso -->
                <div class="progress-container">
                    <div class="progress-bar" style="width: <?php echo $percentual; ?>%;"></div>
                </div>

                <div class="progress-values">
                    <span><strong>R$ <?php echo number_format($v_guardado, 2, ',', '.'); ?></strong> guardados</span>
                    <span>Meta: <strong>R$ <?php echo number_format($v_total, 2, ',', '.'); ?></strong></span>
                </div>

                <!-- Informações do Ritmo de Poupança -->
                <div style="background-color: #f8fafc; border-left: 4px solid var(--azul); padding: 14px 18px; border-radius: 0 10px 10px 0; margin-bottom: 20px; font-size: 0.92rem; color: #334155;">
                    <?php if ($restante <= 0): ?>
                        🎉 <strong>Meta Conquistada!</strong> Você atingiu seu objetivo. Pode resgatar ou criar uma nova meta!
                    <?php else: ?>
                        Faltam <strong>R$ <?php echo number_format($restante, 2, ',', '.'); ?></strong>. 
                        Guardando <strong>R$ <?php echo number_format($v_mensal, 2, ',', '.'); ?>/mês</strong>, você atinge o objetivo em aproximadamente 
                        <strong><?php echo $meses_faltantes; ?> <?php echo $meses_faltantes == 1 ? 'mês' : 'meses'; ?></strong>.
                    <?php endif; ?>
                </div>

                <!-- Formulário de Aporte Rápido -->
                <?php if ($restante > 0): ?>
                <form method="POST" action="metas.php" style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap;">
                    <input type="hidden" name="acao" value="aporte">
                    <input type="hidden" name="meta_id" value="<?php echo $meta['id']; ?>">

                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label for="aporte_<?php echo $meta['id']; ?>">Guardar dinheiro hoje (R$):</label>
                        <input type="number" step="0.50" min="1" id="aporte_<?php echo $meta['id']; ?>" name="novo_aporte" placeholder="Ex: 10,00 da mesada" required>
                    </div>

                    <button type="submit" class="btn-primary" style="height: 46px;">
                        💰 Depositar na Meta (+15 XP)
                    </button>
                </form>
                <?php endif; ?>

                <!-- Histórico de Aportes -->
                <?php
                $meta_id = $meta['id'];
                $historico = $aportes_por_meta[$meta_id] ?? [];
                if (!empty($historico) && !($pdo && $usuario_id)) {
                    $historico = array_reverse($historico);
                }
                ?>
                <details class="historico-aportes" open style="margin-top: 20px; border-top: 1px dashed #e2e8f0; padding-top: 14px;">
                    <summary style="font-size: 0.92rem; font-weight: 700; color: #334155; cursor: pointer; user-select: none; outline: none; display: flex; align-items: center; justify-content: space-between;">
                        <span>📜 Histórico de Aportes</span>
                        <span style="font-size: 0.78rem; background: #e2e8f0; color: #475569; padding: 2px 8px; border-radius: 12px; font-weight: 600;">
                            <?php echo count($historico); ?> <?php echo count($historico) === 1 ? 'aporte' : 'aportes'; ?>
                        </span>
                    </summary>

                    <div style="margin-top: 12px;">
                        <?php if (empty($historico)): ?>
                            <p style="color: #94a3b8; font-size: 0.88rem; font-style: italic; margin: 8px 0 2px 0;">
                                Nenhum aporte registrado ainda nesta meta.
                            </p>
                        <?php else: ?>
                            <div style="display: flex; flex-direction: column; gap: 8px; max-height: 220px; overflow-y: auto; padding-right: 4px;">
                                <?php foreach ($historico as $ap): 
                                    $data_formatada = !empty($ap['criado_em']) ? date('d/m/Y H:i', strtotime($ap['criado_em'])) : date('d/m/Y H:i');
                                    $valor_formatado = number_format((float)$ap['valor'], 2, ',', '.');
                                ?>
                                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.88rem;">
                                        <span style="color: #64748b; font-size: 0.82rem; display: flex; align-items: center; gap: 6px;">
                                            <span>🕒</span> <?php echo $data_formatada; ?>
                                        </span>
                                        <strong style="color: #166534; background: #dcfce7; padding: 2px 8px; border-radius: 6px; font-size: 0.88rem;">
                                            + R$ <?php echo $valor_formatado; ?>
                                        </strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </details>
            </section>
        <?php endforeach; ?>

        <!-- Formulário para Criar Nova Meta -->
        <section id="form-nova-meta" class="nova-meta-box">
            <h3 style="color: #0f172a; margin-bottom: 6px; font-size: 1.25rem;">✨ Criar Nova Meta Financeira</h3>
            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 20px;">
                Qual o próximo sonho que você quer planejar? (Um curso, videogame, viagem escolar, carteira de motorista...)
            </p>

            <form method="POST" action="metas.php" class="form-grid">
                <input type="hidden" name="acao" value="criar_meta">

                <div class="form-group">
                    <label for="nome_meta">Nome do Objetivo</label>
                    <input type="text" id="nome_meta" name="nome_meta" placeholder="Ex: Viagem de Formatura" required>
                </div>

                <div class="form-group">
                    <label for="valor_total">Valor Total Necessário (R$)</label>
                    <input type="number" step="1" min="10" id="valor_total" name="valor_total" placeholder="Ex: 500.00" required>
                </div>

                <div class="form-group">
                    <label for="valor_inicial">Já tem algum valor guardado? (R$)</label>
                    <input type="number" step="1" min="0" id="valor_inicial" name="valor_inicial" placeholder="Ex: 0.00">
                </div>

                <div class="form-group">
                    <label for="aporte_mensal">Quanto planeja guardar por mês? (R$)</label>
                    <input type="number" step="1" min="5" id="aporte_mensal" name="aporte_mensal" placeholder="Ex: 50.00" required>
                </div>

                <div class="form-group" style="grid-column: 1 / -1; margin-top: 8px;">
                    <button type="submit" class="btn-primary">
                        🚀 Salvar Meta e Ganhar +20 XP
                    </button>
                </div>
            </form>
        </section>

        <!-- Seção de Conquistas (Badges) Dinâmicas -->
        <section class="badges-section">
            <h3>🏆 Suas Conquistas Financeiras</h3>
            <div class="badges-grid">
                
                <div class="badge-card <?php echo ($total_acumulado_todas >= 10) ? 'unlocked' : 'locked'; ?>">
                    <div class="badge-icon">🌱</div>
                    <div class="badge-title">Primeiro Passo</div>
                    <div class="badge-desc">Guardou seus primeiros R$ 10,00.</div>
                </div>

                <div class="badge-card <?php echo ($total_acumulado_todas >= 100) ? 'unlocked' : 'locked'; ?>">
                    <div class="badge-icon">🎯</div>
                    <div class="badge-title">Clube dos 100</div>
                    <div class="badge-desc">Acumulou mais de R$ 100,00 poupados!</div>
                </div>

                <div class="badge-card <?php echo (count($lista_metas) >= 2) ? 'unlocked' : 'locked'; ?>">
                    <div class="badge-icon">📋</div>
                    <div class="badge-title">Visionário</div>
                    <div class="badge-desc">Criou 2 ou mais objetivos financeiros.</div>
                </div>

                <div class="badge-card <?php 
                    $tem_concluida = false;
                    foreach ($lista_metas as $m) {
                        if ($m['valor_guardado'] >= $m['valor_total'] && $m['valor_total'] > 0) $tem_concluida = true;
                    }
                    echo $tem_concluida ? 'unlocked' : 'locked';
                ?>">
                    <div class="badge-icon">👑</div>
                    <div class="badge-title">Mestre da Poupança</div>
                    <div class="badge-desc">Concluiu 100% de uma meta financeira!</div>
                </div>

            </div>
        </section>

    </div>

</body>
</html>
