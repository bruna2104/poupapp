<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

$quizzes = [
    [
        'id' => 1,
        'titulo' => 'Básico de Poupança',
        'descricao' => 'Aprenda os fundamentos de guardar dinheiro e criar seu primeiro fundo de emergência.',
        'nivel' => 'Fácil',
        'xp_recompensa' => 20,
        'icone' => '🐷',
        'total_perguntas' => 3
    ],
    [
        'id' => 2,
        'titulo' => 'Consumo Consciente',
        'descricao' => 'Diferencie necessidade de desejo e evite armadilhas de compras por impulso.',
        'nivel' => 'Fácil',
        'xp_recompensa' => 25,
        'icone' => '🛒',
        'total_perguntas' => 3
    ],
    [
        'id' => 3,
        'titulo' => 'Juros e Investimentos',
        'descricao' => 'Descubra o poder dos juros compostos e como fugir das taxas absurdas de dívidas.',
        'nivel' => 'Médio',
        'xp_recompensa' => 30,
        'icone' => '📈',
        'total_perguntas' => 3
    ]
];

// Identifica quizzes já realizados pelo estudante
$quizzes_feitos = [];
if ($pdo && $usuario_id) {
    $stmt = $pdo->prepare("SELECT DISTINCT quiz_id FROM historico_quiz WHERE usuario_id = ?");
    $stmt->execute([$usuario_id]);
    $quizzes_feitos = $stmt->fetchAll(PDO::FETCH_COLUMN);
} elseif (isset($_SESSION['quizzes_concluidos'])) {
    $quizzes_feitos = array_keys($_SESSION['quizzes_concluidos']);
}

$total_xp = array_sum(array_column($quizzes, 'xp_recompensa'));
$total_perguntas = array_sum(array_column($quizzes, 'total_perguntas'));
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafios do Quiz - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .xp-pill {
            background-color: #fef3c7;
            color: #92400e;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .quiz-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .quiz-card {
            background-color: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
            flex-wrap: wrap;
            gap: 16px;
        }
        .quiz-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            border-color: #cbd5e1;
        }
        .quiz-card.concluido {
            border-left: 6px solid var(--verde);
        }
        .quiz-card-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .quiz-icon-wrapper {
            width: 56px;
            height: 56px;
            min-width: 56px;
            border-radius: 14px;
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }
        .badge-dificuldade {
            font-size: 0.75rem;
            padding: 2px 10px;
            border-radius: 12px;
            font-weight: 700;
        }
        .badge-facil { background: #dcfce7; color: #166534; }
        .badge-medio { background: #fef3c7; color: #92400e; }
        .badge-dificil { background: #fee2e2; color: #991b1b; }
        .badge-concluido { background: #dcfce7; color: #15803d; font-size: 0.8rem; font-weight: 700; padding: 4px 10px; border-radius: 12px; }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="font-size: 1.8rem; color: #0f172a; margin-bottom: 4px;">🏆 Desafios do Quiz</h2>
                <p style="color: #64748b; font-size: 0.95rem;">Responda perguntas práticas, ganhe XP e suba de nível nas finanças!</p>
            </div>
            <div style="background: #ffffff; border: 1px solid #e2e8f0; padding: 10px 18px; border-radius: 12px; display: flex; gap: 16px; font-size: 0.88rem;">
                <span>Total disponível: <strong><?php echo $total_xp; ?> XP</strong></span>
                <span>Perguntas: <strong><?php echo $total_perguntas; ?></strong></span>
            </div>
        </div>

        <div class="quiz-list">
            <?php foreach ($quizzes as $q): 
                $ja_fez = in_array($q['id'], $quizzes_feitos);
            ?>
                <a href="jogar_quiz.php?id=<?php echo $q['id']; ?>" class="quiz-card <?php echo $ja_fez ? 'concluido' : ''; ?>">
                    <div class="quiz-card-left">
                        <div class="quiz-icon-wrapper">
                            <?php echo $q['icone']; ?>
                        </div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                                <h3 style="font-size: 1.2rem; color: #0f172a; margin: 0;"><?php echo htmlspecialchars($q['titulo']); ?></h3>
                                <span class="badge-dificuldade <?php echo $q['nivel'] === 'Fácil' ? 'badge-facil' : 'badge-medio'; ?>">
                                    <?php echo $q['nivel']; ?>
                                </span>
                                <?php if ($ja_fez): ?>
                                    <span class="badge-concluido">✓ Concluído</span>
                                <?php endif; ?>
                            </div>
                            <p style="color: #64748b; font-size: 0.92rem; margin: 4px 0 8px 0;">
                                <?php echo htmlspecialchars($q['descricao']); ?>
                            </p>
                            <span style="font-size: 0.8rem; color: #94a3b8; font-weight: 600;">
                                📝 <?php echo $q['total_perguntas']; ?> perguntas
                            </span>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span class="xp-pill">⭐ +<?php echo $q['xp_recompensa']; ?> XP</span>
                        <span class="btn-primary" style="padding: 8px 16px; font-size: 0.88rem;">
                            <?php echo $ja_fez ? 'Jogar Novamente' : 'Iniciar Desafio →'; ?>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

    </div>

</body>
</html>
