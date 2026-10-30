<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

// Endpoint interno AJAX para salvar XP quando terminar o quiz
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salvar_resultado'])) {
    $quiz_id_post = (int)$_POST['quiz_id'];
    $xp_ganho_post = (int)$_POST['xp_ganho'];
    $acertos_post = (int)$_POST['acertos'];
    $total_post = (int)$_POST['total_perguntas'];

    if ($pdo && $usuario_id) {
        // Registra histórico
        $stmt = $pdo->prepare("INSERT INTO historico_quiz (usuario_id, quiz_id, xp_ganho, acertos, total_perguntas) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$usuario_id, $quiz_id_post, $xp_ganho_post, $acertos_post, $total_post]);

        // Credita XP
        $stmt_up = $pdo->prepare("UPDATE usuarios SET xp = xp + ? WHERE id = ?");
        $stmt_up->execute([$xp_ganho_post, $usuario_id]);

        $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + $xp_ganho_post;
    } else {
        // Modo convidado / sessão
        $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + $xp_ganho_post;
        $_SESSION['quizzes_concluidos'][$quiz_id_post] = true;
    }

    echo json_encode(['sucesso' => true, 'novo_xp' => $_SESSION['usuario_xp'] ?? 0]);
    exit;
}

// Obtém o ID do quiz via URL
$quiz_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Banco de dados de Quizzes voltados para Ensino Médio
$quizzes_mock = [
    1 => [
        'titulo' => 'Básico de Poupança',
        'xp' => 20,
        'icone' => '🐷',
        'perguntas' => [
            [
                'enunciado' => 'O que é uma reserva de emergência?',
                'opcoes' => [
                    'A' => 'O limite que o banco libera no cartão de crédito',
                    'B' => 'Dinheiro guardado especificamente para cobrir imprevistos',
                    'C' => 'Um empréstimo que você pede para amigos quando falta grana',
                    'D' => 'Dinheiro reservado exclusivamente para o rolê do fim de semana'
                ],
                'correta' => 'B',
                'explicacao' => 'A reserva de emergência serve para imprevistos (ex: celular quebrado, remédio) sem você precisar se endividar.'
            ],
            [
                'enunciado' => 'Qual é a famosa "Regra dos 10%" para quem recebe mesada ou o primeiro salário?',
                'opcoes' => [
                    'A' => 'Gastar 90% no primeiro dia e torcer para sobrar 10%',
                    'B' => 'Guardar pelo menos 10% assim que o dinheiro entra, antes de gastar qualquer coisa',
                    'C' => 'Emprestar 10% para os colegas de classe',
                    'D' => 'Pedir 10% de desconto em absolutamente tudo'
                ],
                'correta' => 'B',
                'explicacao' => 'O hábito de poupar 10% logo ao receber ("pagar a si mesmo primeiro") constrói seu patrimônio ao longo do tempo.'
            ],
            [
                'enunciado' => 'Se você deixar R$ 100 na gaveta do quarto por 3 anos, o que acontece com o poder de compra desse dinheiro?',
                'opcoes' => [
                    'A' => 'Ele continua exatamente igual, porque as notas não mudam',
                    'B' => 'Ele aumenta, porque as notas ficaram guardadas',
                    'C' => 'Ele diminui por causa da inflação (as coisas no mercado e lojas ficam mais caras)',
                    'D' => 'Ele dobra de valor automaticamente'
                ],
                'correta' => 'C',
                'explicacao' => 'A inflação faz com que os produtos fiquem mais caros. Dinheiro parado na gaveta perde poder de compra.'
            ]
        ]
    ],
    2 => [
        'titulo' => 'Consumo Consciente',
        'xp' => 25,
        'icone' => '🛒',
        'perguntas' => [
            [
                'enunciado' => 'Antes de comprar um item por impulso (como uma roupa cara ou skin de jogo), qual é a atitude mais inteligente?',
                'opcoes' => [
                    'A' => 'Comprar na mesma hora para aproveitar a "sensação boa"',
                    'B' => 'Aplicar a regra das 48 horas: esperar 2 dias para ver se você realmente precisa daquilo',
                    'C' => 'Parcelar no cartão de crédito no maior número de vezes possível',
                    'D' => 'Pedir dinheiro emprestado'
                ],
                'correta' => 'B',
                'explicacao' => 'Esperar 24h a 48h antes de comprar esfria a empolgação passageira e evita o arrependimento do impulso.'
            ],
            [
                'enunciado' => 'Qual a principal diferença entre "Querer" e "Precisar"?',
                'opcoes' => [
                    'A' => 'Não existe diferença, tudo o que queremos nós precisamos',
                    'B' => 'Precisar é sobrevivência/essencial (transporte, saúde, comida); Querer é desejo (o tênis de marca, o lanche gourmet)',
                    'C' => 'Precisar é sempre mais caro do que Querer',
                    'D' => 'Querer é para adultos e Precisar é para adolescentes'
                ],
                'correta' => 'B',
                'explicacao' => 'Distinguir necessidade de puro desejo é a principal chave para o seu dinheiro sobrar todo mês.'
            ],
            [
                'enunciado' => 'Você quer comprar um videogame ou celular novo. Qual estratégia é mais saudável financeiramente?',
                'opcoes' => [
                    'A' => 'Juntar o valor mês a mês numa meta e tentar desconto no pagamento à vista (Pix)',
                    'B' => 'Parcelar em 24x no carnê com juros altos',
                    'C' => 'Entrar no cheque especial',
                    'D' => 'Pegar o cartão de crédito emprestado sem ter certeza de como vai pagar'
                ],
                'correta' => 'A',
                'explicacao' => 'Ao planejar e pagar à vista, você não paga juros e frequentemente ganha de 5% a 15% de desconto no Pix!'
            ]
        ]
    ],
    3 => [
        'titulo' => 'Juros e Investimentos',
        'xp' => 30,
        'icone' => '📈',
        'perguntas' => [
            [
                'enunciado' => 'O que são "Juros Compostos" conhecidos como a mágica dos investimentos?',
                'opcoes' => [
                    'A' => 'Juros que o banco cobra de você quando você esquece de pagar uma conta',
                    'B' => 'Juros sobre juros: o rendimento do dinheiro começa a render ainda mais dinheiro com o passar dos meses',
                    'C' => 'Uma taxa fixa que você paga para abrir uma conta',
                    'D' => 'Um imposto cobrado pelo governo em compras internacionais'
                ],
                'correta' => 'B',
                'explicacao' => 'Nos juros compostos, o dinheiro trabalha para você! Os juros de cada mês somam ao saldo e geram mais juros no mês seguinte.'
            ],
            [
                'enunciado' => 'Qual é o maior perigo dos juros do "Rotativo do Cartão de Crédito" ou de atrasar faturas?',
                'opcoes' => [
                    'A' => 'Nenhum perigo, o banco perdoa o valor no final do ano',
                    'B' => 'As taxas de juros no Brasil passam de 300% ao ano, virando uma bola de neve incontrolável',
                    'C' => 'Você apenas perde pontos de fidelidade no cartão',
                    'D' => 'O cartão de crédito apenas cancela a assinatura da Netflix'
                ],
                'correta' => 'B',
                'explicacao' => 'O rotativo do cartão tem uma das taxas mais altas do mundo. Uma dívida de R$ 200 pode virar mais de R$ 800 em poucos meses.'
            ],
            [
                'enunciado' => 'O que é a taxa SELIC de que tanto se fala nas notícias?',
                'opcoes' => [
                    'A' => 'A taxa básica de juros da economia brasileira definida pelo Banco Central',
                    'B' => 'Um aplicativo de apostas esportivas',
                    'C' => 'O nome da moeda digital do Brasil',
                    'D' => 'Uma taxa cobrada apenas em compras de supermercado'
                ],
                'correta' => 'A',
                'explicacao' => 'A Selic é a taxa básica de juros: quando ela sobe, os investimentos de renda fixa rendem mais, e os empréstimos ficam mais caros.'
            ]
        ]
    ]
];

$quiz = $quizzes_mock[$quiz_id] ?? $quizzes_mock[1];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($quiz['titulo']); ?> - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .quiz-container {
            max-width: 760px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }
        .quiz-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .quiz-voltar {
            text-decoration: none;
            color: #64748b;
            font-weight: 700;
            font-size: 0.95rem;
        }
        .quiz-voltar:hover { color: var(--azul); }
        .quiz-xp {
            color: #b45309;
            background: #fef3c7;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 0.85rem;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .progress-bar {
            height: 10px;
            background: #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .progress-fill {
            height: 100%;
            background: var(--azul);
            width: 0%;
            transition: width 0.3s ease;
        }
        .opcao-btn {
            width: 100%;
            text-align: left;
            padding: 16px 20px;
            margin-bottom: 12px;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.98rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 14px;
            color: #1e293b;
        }
        .opcao-letra {
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.85rem;
            color: #475569;
        }
        .opcao-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
        .opcao-btn.correta { background: #dcfce7 !important; border-color: var(--verde) !important; color: #15803d !important; font-weight: 600; }
        .opcao-btn.correta .opcao-letra { background: var(--verde) !important; border-color: var(--verde) !important; color: #ffffff !important; }
        .opcao-btn.incorreta { background: #fee2e2 !important; border-color: #ef4444 !important; color: #b91c1c !important; }
        .opcao-btn.incorreta .opcao-letra { background: #ef4444 !important; border-color: #ef4444 !important; color: #ffffff !important; }
        
        .feedback-box {
            display: none;
            padding: 16px 20px;
            border-radius: 12px;
            margin-top: 18px;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        .feedback-box.correto { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .feedback-box.incorreto { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        
        .btn-proximo {
            display: none;
            margin-top: 20px;
            width: 100%;
            padding: 14px;
            background: var(--azul);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-proximo:hover { background: var(--azul-escuro); }
    </style>
</head>
<body>

    <div class="container container-estreito">
        <?php include 'header.php'; ?>

        <div class="quiz-container">
            <div class="quiz-topbar">
                <a href="quizzes.php" class="quiz-voltar">← Voltar para Quizzes</a>
                <span class="quiz-xp">⭐ Recompensa: +<?php echo $quiz['xp']; ?> XP</span>
            </div>

            <h2 style="color: #0f172a; margin-bottom: 12px; font-size: 1.5rem;">
                <?php echo $quiz['icone']; ?> <?php echo htmlspecialchars($quiz['titulo']); ?>
            </h2>

            <div class="progress-label">
                <span id="progress-texto">Pergunta 1 de <?php echo count($quiz['perguntas']); ?></span>
                <span id="score-texto">Acertos: 0</span>
            </div>
            <div class="progress-bar">
                <div id="progress" class="progress-fill"></div>
            </div>

            <!-- Pergunta Atual -->
            <div id="quiz-screen">
                <h3 id="pergunta-titulo" style="color: #1e293b; margin-bottom: 20px; font-size: 1.15rem; line-height: 1.4;"></h3>
                <div id="opcoes-container"></div>
                <div id="feedback" class="feedback-box"></div>
                <button id="btn-proximo" class="btn-proximo" onclick="proximaPergunta()">Próxima Pergunta →</button>
            </div>

            <!-- Tela de Conclusão -->
            <div id="final-screen" style="display: none; text-align: center; padding: 24px 0;">
                <span style="font-size: 3.5rem;">🏆</span>
                <h2 style="color: #0f172a; margin-top: 10px; font-size: 1.7rem;">Quiz Concluído!</h2>
                <p id="final-msg" style="color: #64748b; margin-bottom: 20px; font-size: 1rem;">
                    Parabéns pelo seu empenho em aprender a cuidar do seu dinheiro.
                </p>
                <div style="background: #fef3c7; color: #92400e; padding: 16px 24px; border-radius: 14px; display: inline-block; font-weight: 800; font-size: 1.25rem; margin-bottom: 24px; border: 1px solid #fde68a;">
                    ⭐ +<?php echo $quiz['xp']; ?> XP Conquistados!
                </div>
                <br>
                <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                    <a href="quizzes.php" class="btn-primary" style="text-decoration: none;">Ver outros Quizzes</a>
                    <a href="metas.php" class="btn-primary" style="background: var(--azul); text-decoration: none;">Ir para Minhas Metas</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const perguntas = <?php echo json_encode($quiz['perguntas'], JSON_UNESCAPED_UNICODE); ?>;
        const quizId = <?php echo $quiz_id; ?>;
        const xpRecompensa = <?php echo $quiz['xp']; ?>;
        let indiceAtual = 0;
        let acertos = 0;
        let respondido = false;

        function carregarPergunta() {
            respondido = false;
            const q = perguntas[indiceAtual];
            
            // Barra de progresso
            const progresso = ((indiceAtual) / perguntas.length) * 100;
            document.getElementById('progress').style.width = progresso + '%';

            document.getElementById('pergunta-titulo').innerText = `${indiceAtual + 1}. ${q.enunciado}`;
            document.getElementById('progress-texto').innerText = `Pergunta ${indiceAtual + 1} de ${perguntas.length}`;
            document.getElementById('score-texto').innerText = `Acertos: ${acertos}`;
            
            const container = document.getElementById('opcoes-container');
            container.innerHTML = '';

            Object.keys(q.opcoes).forEach(chave => {
                const btn = document.createElement('button');
                btn.className = 'opcao-btn';
                btn.innerHTML = `<span class="opcao-letra">${chave}</span> <span>${q.opcoes[chave]}</span>`;
                btn.onclick = () => responder(chave, q.correta, q.explicacao, btn);
                container.appendChild(btn);
            });

            document.getElementById('feedback').style.display = 'none';
            document.getElementById('btn-proximo').style.display = 'none';
        }

        function responder(opcaoEscolhida, opcaoCorreta, explicacao, elementoClicado) {
            if (respondido) return;
            respondido = true;

            const botoes = document.querySelectorAll('.opcao-btn');
            const feedback = document.getElementById('feedback');

            botoes.forEach(btn => btn.style.pointerEvents = 'none');

            if (opcaoEscolhida === opcaoCorreta) {
                acertos++;
                elementoClicado.classList.add('correta');
                feedback.className = 'feedback-box correto';
                feedback.innerHTML = `<strong>✨ Mandou bem! Resposta Correta.</strong><br>${explicacao}`;
            } else {
                elementoClicado.classList.add('incorreta');
                feedback.className = 'feedback-box incorreto';
                feedback.innerHTML = `<strong>❌ Resposta incorreta.</strong><br>${explicacao}`;
                
                // Destaca a correta para o estudante aprender
                botoes.forEach(btn => {
                    if (btn.querySelector('.opcao-letra').innerText === opcaoCorreta) {
                        btn.classList.add('correta');
                    }
                });
            }

            document.getElementById('score-texto').innerText = `Acertos: ${acertos}`;
            feedback.style.display = 'block';
            document.getElementById('btn-proximo').style.display = 'block';
        }

        function proximaPergunta() {
            indiceAtual++;
            if (indiceAtual < perguntas.length) {
                carregarPergunta();
            } else {
                finalizarQuiz();
            }
        }

        function finalizarQuiz() {
            document.getElementById('progress').style.width = '100%';
            document.getElementById('quiz-screen').style.display = 'none';
            document.getElementById('final-screen').style.display = 'block';
            document.getElementById('final-msg').innerText = `Você acertou ${acertos} de ${perguntas.length} perguntas.`;

            // Envia ao backend para salvar XP
            const formData = new FormData();
            formData.append('salvar_resultado', '1');
            formData.append('quiz_id', quizId);
            formData.append('xp_ganho', xpRecompensa);
            formData.append('acertos', acertos);
            formData.append('total_perguntas', perguntas.length);

            fetch('jogar_quiz.php', {
                method: 'POST',
                body: formData
            }).then(r => r.json()).then(data => {
                console.log('Resultado salvo:', data);
            }).catch(e => console.error(e));
        }

        // Inicializa o quiz
        carregarPergunta();
    </script>
</body>
</html>
