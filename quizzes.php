<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

$quizzes = [
    [
        'id' => 1,
        'titulo' => 'Básico de Poupança',
        'descricao' => 'Fundamentos para guardar dinheiro e montar sua reserva de emergência.',
        'nivel' => 'Básico',
        'xp_recompensa' => 20,
        'icone' => '🐷',
        'total_perguntas' => 3,
        'tempo' => '~2 min'
    ],
    [
        'id' => 2,
        'titulo' => 'Consumo Consciente',
        'descricao' => 'Diferencie necessidade de desejo e evite compras por impulso.',
        'nivel' => 'Básico',
        'xp_recompensa' => 25,
        'icone' => '🛒',
        'total_perguntas' => 3,
        'tempo' => '~2 min'
    ],
    [
        'id' => 3,
        'titulo' => 'Juros e Investimentos',
        'descricao' => 'Entenda os juros compostos e fuja das taxas abusivas de dívidas.',
        'nivel' => 'Intermediário',
        'xp_recompensa' => 30,
        'icone' => '📈',
        'total_perguntas' => 3,
        'tempo' => '~2 min'
    ],
    [
        'id' => 4,
        'titulo' => 'Primeiro Salário & Vida Adulta',
        'descricao' => 'Domine salário líquido, proteção contra golpes e gestão financeira.',
        'nivel' => 'Vida Adulta',
        'xp_recompensa' => 35,
        'icone' => '💼',
        'total_perguntas' => 3,
        'tempo' => '~2 min'
    ]
];

// Consulta desempenho real (melhor nota e XP por desafio)
$desempenho_quizzes = [];
if ($pdo && $usuario_id) {
    $stmt = $pdo->prepare("
        SELECT quiz_id,
               MAX(acertos) AS melhor_acertos,
               MAX(total_perguntas) AS total_perguntas,
               MAX(xp_ganho) AS melhor_xp
        FROM historico_quiz
        WHERE usuario_id = ?
        GROUP BY quiz_id
    ");
    $stmt->execute([$usuario_id]);
    while ($row = $stmt->fetch()) {
        $qid = (int)$row['quiz_id'];
        $desempenho_quizzes[$qid] = [
            'acertos' => (int)$row['melhor_acertos'],
            'total' => (int)$row['total_perguntas'],
            'xp' => (int)$row['melhor_xp']
        ];
    }
} else {
    $concluidos_sessao = $_SESSION['quizzes_concluidos'] ?? [];
    $notas_sessao = $_SESSION['quizzes_melhor_nota'] ?? [];
    foreach ($quizzes as $q_item) {
        $qid = $q_item['id'];
        if (!empty($concluidos_sessao[$qid]) || isset($notas_sessao[$qid])) {
            $nota = $notas_sessao[$qid] ?? null;
            $desempenho_quizzes[$qid] = [
                'acertos' => $nota ? (int)$nota['acertos'] : $q_item['total_perguntas'],
                'total' => $nota ? (int)$nota['total'] : $q_item['total_perguntas'],
                'xp' => $q_item['xp_recompensa']
            ];
        }
    }
}

$total_desafios = count($quizzes);
$desafios_dominados = 0;
$xp_ganho_quizzes = 0;
$soma_acertos = 0;
$soma_perguntas = 0;

foreach ($quizzes as $q_item) {
    $qid = $q_item['id'];
    if (isset($desempenho_quizzes[$qid])) {
        $desafios_dominados++;
        $xp_ganho_quizzes += $desempenho_quizzes[$qid]['xp'];
        $soma_acertos += $desempenho_quizzes[$qid]['acertos'];
        $soma_perguntas += $desempenho_quizzes[$qid]['total'];
    }
}

$total_xp_disponivel = array_sum(array_column($quizzes, 'xp_recompensa'));
$progresso_trilha = $total_desafios > 0 ? round(($desafios_dominados / $total_desafios) * 100) : 0;
$aproveitamento_medio = $soma_perguntas > 0 ? round(($soma_acertos / $soma_perguntas) * 100) : 0;
$qtd_pendentes = $total_desafios - $desafios_dominados;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trilha de Quizzes - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Painel de Trilha de Domínio (RF-01) */
        .mastery-panel {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 28px 32px;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
        }

        .mastery-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .mastery-eyebrow {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            color: #94a3b8;
            margin-bottom: 6px;
        }

        .mastery-title {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .mastery-subtitle {
            font-size: 0.92rem;
            color: #cbd5e1;
        }

        .mastery-metrics {
            display: flex;
            gap: 28px;
            align-items: center;
        }

        .mastery-metric {
            text-align: right;
        }

        .mastery-metric-label {
            display: block;
            font-size: 0.74rem;
            color: #94a3b8;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .mastery-metric-value {
            font-size: 1.25rem;
            font-weight: 800;
            color: #ffffff;
        }

        .mastery-progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.84rem;
            color: #cbd5e1;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .mastery-progress-track {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            overflow: hidden;
        }

        .mastery-progress-fill {
            height: 100%;
            background: #22c55e;
            border-radius: 999px;
            transition: width 0.35s ease;
        }

        /* Filtros em Pill Switcher (RF-02) */
        .quiz-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .pill-switcher {
            display: inline-flex;
            background: #e2e8f0;
            padding: 4px;
            border-radius: 10px;
            gap: 4px;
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
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pill-btn:hover {
            color: #0f172a;
        }

        .pill-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
        }

        .pill-count {
            font-size: 0.74rem;
            color: #64748b;
            font-weight: 700;
        }

        .pill-btn.active .pill-count {
            color: #0f172a;
        }

        .toolbar-hint {
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 500;
        }

        /* Grid de 2 Colunas (RF-03) */
        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .quiz-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 18px;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .quiz-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
        }

        .quiz-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .quiz-meta-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quiz-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .quiz-level {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
            letter-spacing: 0.01em;
        }

        .quiz-xp-tag {
            font-size: 0.76rem;
            font-weight: 700;
            color: #0f172a;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .quiz-card-body h3 {
            font-size: 1.12rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
            letter-spacing: -0.01em;
        }

        .quiz-card-body p {
            font-size: 0.88rem;
            color: #64748b;
            line-height: 1.45;
            margin: 0;
        }

        .quiz-card-footer {
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 0.82rem;
        }

        .quiz-status-pending {
            color: #64748b;
            font-weight: 500;
        }

        .quiz-status-done {
            color: #059669;
            font-weight: 600;
        }

        .quiz-action-start {
            color: #0f172a;
            font-weight: 700;
        }

        .quiz-action-redo {
            color: #64748b;
            font-weight: 600;
            transition: color 0.15s ease;
        }

        .quiz-card:hover .quiz-action-redo {
            color: #0f172a;
        }

        /* Estado Vazio */
        .empty-state {
            display: none;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 16px;
            padding: 40px 24px;
            text-align: center;
            color: #64748b;
        }

        .empty-state-icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .empty-state h4 {
            color: #0f172a;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .empty-state p {
            font-size: 0.88rem;
            margin: 0;
        }

        @media (max-width: 768px) {
            .mastery-panel {
                padding: 22px 20px;
            }
            .mastery-metrics {
                width: 100%;
                justify-content: flex-start;
                gap: 24px;
            }
            .mastery-metric {
                text-align: left;
            }
            .quiz-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <!-- Painel de Trilha de Domínio (RF-01) -->
        <section class="mastery-panel">
            <div class="mastery-top">
                <div>
                    <div class="mastery-eyebrow">Trilha de Domínio Financeiro</div>
                    <h2 class="mastery-title">Desafios de Avaliação</h2>
                    <p class="mastery-subtitle">Consolide conhecimentos práticos da vida escolar à independência financeira.</p>
                </div>

                <div class="mastery-metrics">
                    <div class="mastery-metric">
                        <span class="mastery-metric-label">XP ganho nos quizzes</span>
                        <span class="mastery-metric-value"><?php echo $xp_ganho_quizzes; ?> <span style="font-size: 0.85rem; color: #94a3b8; font-weight: 600;">/ <?php echo $total_xp_disponivel; ?></span></span>
                    </div>
                    <div class="mastery-metric">
                        <span class="mastery-metric-label">Aproveitamento médio</span>
                        <span class="mastery-metric-value"><?php echo $aproveitamento_medio; ?>%</span>
                    </div>
                </div>
            </div>

            <div class="mastery-progress-header">
                <span><?php echo $desafios_dominados; ?> de <?php echo $total_desafios; ?> desafios dominados</span>
                <span><?php echo $progresso_trilha; ?>%</span>
            </div>
            <div class="mastery-progress-track">
                <div class="mastery-progress-fill" style="width: <?php echo $progresso_trilha; ?>%;"></div>
            </div>
        </section>

        <!-- Barra de Filtros Pill Switcher (RF-02) -->
        <div class="quiz-toolbar">
            <div class="pill-switcher" role="tablist" aria-label="Filtrar desafios">
                <button type="button" class="pill-btn active" onclick="filtrarQuizzes('todos', this)">
                    Todos <span class="pill-count"><?php echo $total_desafios; ?></span>
                </button>
                <button type="button" class="pill-btn" onclick="filtrarQuizzes('pendente', this)">
                    Pendentes <span class="pill-count"><?php echo $qtd_pendentes; ?></span>
                </button>
                <button type="button" class="pill-btn" onclick="filtrarQuizzes('concluido', this)">
                    Concluídos <span class="pill-count"><?php echo $desafios_dominados; ?></span>
                </button>
            </div>
            <span class="toolbar-hint">12 questões práticas • <?php echo $total_xp_disponivel; ?> XP totais</span>
        </div>

        <!-- Catálogo em Grid de 2 Colunas (RF-03 & RF-04) -->
        <div class="quiz-grid" id="quiz-grid">
            <?php foreach ($quizzes as $q):
                $nota = $desempenho_quizzes[$q['id']] ?? null;
                $concluido = ($nota !== null);
                $status_attr = $concluido ? 'concluido' : 'pendente';
            ?>
                <a href="jogar_quiz.php?id=<?php echo $q['id']; ?>" class="quiz-card" data-status="<?php echo $status_attr; ?>">
                    <div>
                        <div class="quiz-card-top">
                            <div class="quiz-meta-left">
                                <span class="quiz-icon"><?php echo $q['icone']; ?></span>
                                <span class="quiz-level"><?php echo htmlspecialchars($q['nivel']); ?></span>
                            </div>
                            <span class="quiz-xp-tag">+<?php echo $q['xp_recompensa']; ?> XP</span>
                        </div>

                        <div class="quiz-card-body" style="margin-top: 16px;">
                            <h3><?php echo htmlspecialchars($q['titulo']); ?></h3>
                            <p><?php echo htmlspecialchars($q['descricao']); ?></p>
                        </div>
                    </div>

                    <div class="quiz-card-footer">
                        <?php if ($concluido): ?>
                            <span class="quiz-status-done">✓ Melhor nota: <?php echo $nota['acertos']; ?>/<?php echo $nota['total']; ?></span>
                            <span class="quiz-action-redo">Refazer</span>
                        <?php else: ?>
                            <span class="quiz-status-pending"><?php echo $q['total_perguntas']; ?> perguntas • <?php echo $q['tempo']; ?></span>
                            <span class="quiz-action-start">Começar →</span>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Estado Vazio para Filtros (RF-02) -->
        <div class="empty-state" id="empty-state">
            <div class="empty-state-icon" id="empty-icon">✓</div>
            <h4 id="empty-title">Nenhum desafio nesta visualização</h4>
            <p id="empty-desc">Alterne o filtro acima para visualizar os demais módulos.</p>
        </div>
    </div>

    <script>
        function filtrarQuizzes(filtro, btn) {
            document.querySelectorAll('.pill-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const cards = document.querySelectorAll('#quiz-grid .quiz-card');
            let visiveis = 0;

            cards.forEach(card => {
                const status = card.getAttribute('data-status');
                const mostrar = (filtro === 'todos') || (status === filtro);
                card.style.display = mostrar ? 'flex' : 'none';
                if (mostrar) visiveis++;
            });

            const emptyState = document.getElementById('empty-state');
            const emptyIcon = document.getElementById('empty-icon');
            const emptyTitle = document.getElementById('empty-title');
            const emptyDesc = document.getElementById('empty-desc');

            if (visiveis === 0) {
                if (filtro === 'pendente') {
                    emptyIcon.textContent = '✓';
                    emptyTitle.textContent = 'Trilha 100% concluída';
                    emptyDesc.textContent = 'Você já respondeu a todos os desafios disponíveis. Você pode refazer qualquer módulo para melhorar sua nota.';
                } else {
                    emptyIcon.textContent = '○';
                    emptyTitle.textContent = 'Nenhum desafio concluído ainda';
                    emptyDesc.textContent = 'Selecione "Todos" ou "Pendentes" para iniciar seu primeiro desafio.';
                }
                emptyState.style.display = 'block';
            } else {
                emptyState.style.display = 'none';
            }
        }
    </script>

</body>
</html>
