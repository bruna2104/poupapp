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

// 1. Processamento de Aporte ou Nova Meta
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST['acao'] ?? 'atualizar';

    if ($acao === 'aporte') {
        $meta_id = (int)($_POST['meta_id'] ?? 0);
        $novo_aporte = floatval($_POST['novo_aporte'] ?? 0);

        if ($novo_aporte > 0) {
            if ($pdo && $usuario_id) {
                // Atualiza no banco
                $stmt = $pdo->prepare("UPDATE metas SET valor_guardado = valor_guardado + ? WHERE id = ? AND usuario_id = ?");
                $stmt->execute([$novo_aporte, $meta_id, $usuario_id]);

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
            if ($pdo && $usuario_id) {
                $stmt = $pdo->prepare("INSERT INTO metas (usuario_id, nome, valor_total, valor_guardado, aporte_mensal) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$usuario_id, $nome_nova, $total_novo, $inicial, $aporte_mensal_novo]);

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
                $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + 20;
            }
            $msg_sucesso = "🎯 Nova meta \"$nome_nova\" criada com sucesso! (+20 XP)";
        } else {
            $msg_erro = "Preencha o nome da meta e o valor total desejado.";
        }
    }
}

// 2. Busca as metas existentes
$lista_metas = [];
if ($pdo && $usuario_id) {
    $stmt = $pdo->prepare("SELECT * FROM metas WHERE usuario_id = ? ORDER BY id DESC");
    $stmt->execute([$usuario_id]);
    $lista_metas = $stmt->fetchAll();

    // Se usuário não tiver nenhuma meta cadastrada ainda, cria a inicial
    if (empty($lista_metas)) {
        $stmt_init = $pdo->prepare("INSERT INTO metas (usuario_id, nome, valor_total, valor_guardado, aporte_mensal) VALUES (?, ?, ?, ?, ?)");
        $stmt_init->execute([$usuario_id, 'Reserva de Emergência / Celular', 350.00, 120.00, 40.00]);

        $stmt->execute([$usuario_id]);
        $lista_metas = $stmt->fetchAll();
    }
} else {
    $lista_metas = $_SESSION['guest_metas'];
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
