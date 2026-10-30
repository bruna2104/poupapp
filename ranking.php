<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

// Busca os alunos com mais XP no banco
$ranking = [];

if ($pdo) {
    $stmt = $pdo->query("SELECT id, nome, xp FROM usuarios ORDER BY xp DESC, id ASC LIMIT 10");
    $ranking = $stmt->fetchAll();
}

// Se tiver poucos usuários no banco de dados, complementamos com alunos fictícios da turma para demonstração
if (count($ranking) < 5) {
    $alunos_ficticios = [
        ['id' => 991, 'nome' => 'Beatriz Lima (3º Ano A)', 'xp' => 180],
        ['id' => 992, 'nome' => 'Gabriel Santos (2º Ano B)', 'xp' => 140],
        ['id' => 993, 'nome' => 'Camila Rocha (1º Ano A)', 'xp' => 95],
        ['id' => 994, 'nome' => 'Felipe Martins (3º Ano C)', 'xp' => 60],
        ['id' => 995, 'nome' => 'Mariana Alves (2º Ano A)', 'xp' => 35]
    ];

    // Se o usuário atual existir e não estiver na lista, adiciona ele
    if ($usuario_atual) {
        $ranking[] = [
            'id' => $usuario_atual['id'],
            'nome' => $usuario_atual['nome'] . ' (Você)',
            'xp' => (int)$usuario_atual['xp']
        ];
    }

    $ranking = array_merge($ranking, $alunos_ficticios);

    // Reordena pelo maior XP
    usort($ranking, function($a, $b) {
        return $b['xp'] <=> $a['xp'];
    });
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking da Turma - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .ranking-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            margin-bottom: 24px;
        }

        .podio-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 28px;
            align-items: flex-end;
            text-align: center;
        }

        .podio-item {
            background: #f8fafc;
            border-radius: 14px;
            padding: 16px 10px;
            border: 1.5px solid #e2e8f0;
        }

        .podio-item.primeiro {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-color: #f59e0b;
            padding: 24px 10px;
        }

        .podio-item.segundo {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .podio-item.terceiro {
            background: #fdf4ff;
            border-color: #f0abfc;
        }

        .podio-medalha {
            font-size: 2rem;
            display: block;
            margin-bottom: 6px;
        }

        .ranking-tabela {
            width: 100%;
            border-collapse: collapse;
        }

        .ranking-tabela th {
            text-align: left;
            padding: 12px 14px;
            font-size: 0.8rem;
            color: #64748b;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
        }

        .ranking-tabela td {
            padding: 14px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
            color: #334155;
        }

        .ranking-linha.atual {
            background-color: #f0fdf4;
            font-weight: 700;
            border-left: 4px solid var(--verde);
        }

        .ranking-linha.atual td {
            color: #166534;
        }

        .posicao-badge {
            font-weight: 800;
            color: #64748b;
            font-size: 1rem;
            width: 32px;
            display: inline-block;
        }
    </style>
</head>
<body>

    <div class="container container-estreito">
        <?php include 'header.php'; ?>

        <div style="margin-bottom: 24px;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <span style="font-size: 1.6rem;">🏆</span>
                <h2 style="font-size: 1.8rem; color: #0f172a; margin: 0;">Ranking da Turma</h2>
            </div>
            <p style="color: #64748b; font-size: 0.95rem;">
                Veja os estudantes que mais acumularam XP através de quizzes, leituras e metas financeiras cumpridas!
            </p>
        </div>

        <section class="ranking-card">
            <!-- Pódio dos Top 3 -->
            <?php if (count($ranking) >= 3): ?>
            <div class="podio-grid">
                <!-- 2º Lugar -->
                <div class="podio-item segundo">
                    <span class="podio-medalha">🥈</span>
                    <strong style="display: block; font-size: 0.95rem; color: #334155;">
                        <?php echo htmlspecialchars($ranking[1]['nome']); ?>
                    </strong>
                    <span style="font-size: 0.82rem; color: #64748b; font-weight: 700;">
                        ⭐ <?php echo $ranking[1]['xp']; ?> XP
                    </span>
                </div>

                <!-- 1º Lugar -->
                <div class="podio-item primeiro">
                    <span class="podio-medalha">🥇</span>
                    <strong style="display: block; font-size: 1.05rem; color: #78350f;">
                        <?php echo htmlspecialchars($ranking[0]['nome']); ?>
                    </strong>
                    <span style="font-size: 0.9rem; color: #92400e; font-weight: 800;">
                        ⭐ <?php echo $ranking[0]['xp']; ?> XP
                    </span>
                </div>

                <!-- 3º Lugar -->
                <div class="podio-item terceiro">
                    <span class="podio-medalha">🥉</span>
                    <strong style="display: block; font-size: 0.95rem; color: #334155;">
                        <?php echo htmlspecialchars($ranking[2]['nome']); ?>
                    </strong>
                    <span style="font-size: 0.82rem; color: #64748b; font-weight: 700;">
                        ⭐ <?php echo $ranking[2]['xp']; ?> XP
                    </span>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tabela Completa de Classificação -->
            <table class="ranking-tabela">
                <thead>
                    <tr>
                        <th style="width: 50px;">Posição</th>
                        <th>Estudante</th>
                        <th>Nível</th>
                        <th style="text-align: right;">Total de XP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $posicao = 1;
                    foreach ($ranking as $aluno): 
                        $eh_atual = ($usuario_id && $aluno['id'] == $usuario_id);
                        $aluno_nivel = calcular_nivel($aluno['xp']);
                    ?>
                        <tr class="ranking-linha <?php echo $eh_atual ? 'atual' : ''; ?>">
                            <td>
                                <span class="posicao-badge">
                                    <?php 
                                    if ($posicao === 1) echo '🥇';
                                    elseif ($posicao === 2) echo '🥈';
                                    elseif ($posicao === 3) echo '🥉';
                                    else echo '#' . $posicao;
                                    ?>
                                </span>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($aluno['nome']); ?>
                                <?php if ($eh_atual): ?>
                                    <span style="font-size: 0.72rem; background: var(--verde); color: white; padding: 2px 6px; border-radius: 8px; margin-left: 6px;">Você</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span style="font-size: 0.82rem; color: #64748b;">
                                    <?php echo $aluno_nivel['badge']; ?> <?php echo $aluno_nivel['titulo']; ?>
                                </span>
                            </td>
                            <td style="text-align: right; font-weight: 800; color: #0f172a;">
                                ⭐ <?php echo (int)$aluno['xp']; ?>
                            </td>
                        </tr>
                    <?php 
                        $posicao++;
                    endforeach; 
                    ?>
                </tbody>
            </table>
        </section>

        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 18px; text-align: center;">
            <p style="color: #1e40af; margin-bottom: 12px; font-size: 0.95rem;">
                Quer subir no ranking da turma? Faça mais quizzes e cumpra suas metas!
            </p>
            <div style="display: flex; gap: 10px; justify-content: center;">
                <a href="quizzes.php" class="btn-primary" style="text-decoration: none; padding: 8px 18px; font-size: 0.88rem;">Jogar Quizzes</a>
                <a href="metas.php" class="btn-primary" style="background: var(--azul); text-decoration: none; padding: 8px 18px; font-size: 0.88rem;">Guardar em Metas</a>
            </div>
        </div>

    </div>

</body>
</html>
