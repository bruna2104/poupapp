<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

// Endpoint interno AJAX para salvar XP e desempenho ao concluir o quiz
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salvar_resultado'])) {
    header('Content-Type: application/json; charset=utf-8');

    $quiz_id_post = (int)$_POST['quiz_id'];
    $xp_ganho_post = (int)$_POST['xp_ganho'];
    $acertos_post = (int)$_POST['acertos'];
    $total_post = (int)$_POST['total_perguntas'];

    if ($pdo && $usuario_id) {
        // Registra histórico no banco
        $stmt = $pdo->prepare("INSERT INTO historico_quiz (usuario_id, quiz_id, xp_ganho, acertos, total_perguntas) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$usuario_id, $quiz_id_post, $xp_ganho_post, $acertos_post, $total_post]);

        // Credita XP
        $stmt_up = $pdo->prepare("UPDATE usuarios SET xp = xp + ? WHERE id = ?");
        $stmt_up->execute([$xp_ganho_post, $usuario_id]);

        $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + $xp_ganho_post;
    } else {
        // Modo convidado / sessão
        $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + $xp_ganho_post;
    }

    // Registra conclusão e melhor nota na sessão (suporte completo ao modo convidado e cache local)
    $_SESSION['quizzes_concluidos'][$quiz_id_post] = true;
    $nota_anterior = $_SESSION['quizzes_melhor_nota'][$quiz_id_post] ?? null;
    if (!$nota_anterior || $acertos_post >= (int)($nota_anterior['acertos'] ?? 0)) {
        $_SESSION['quizzes_melhor_nota'][$quiz_id_post] = [
            'acertos' => $acertos_post,
            'total' => $total_post
        ];
    }

    echo json_encode([
        'sucesso' => true,
        'novo_xp' => $_SESSION['usuario_xp'] ?? 0,
        'melhor_nota' => $_SESSION['quizzes_melhor_nota'][$quiz_id_post]
    ]);
    exit;
}

// Obtém o ID do quiz via URL
$quiz_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Catálogo de Quizzes alinhado ao perfil Jovem Adulto / Ensino Médio
$quizzes_mock = [
    1 => [
        'titulo' => 'Básico de Poupança',
        'nivel' => 'Básico',
        'xp' => 20,
        'icone' => '🐷',
        'perguntas' => [
            [
                'enunciado' => 'O que é uma reserva de emergência?',
                'opcoes' => [
                    'A' => 'O limite que o banco libera no cartão de crédito',
                    'B' => 'Dinheiro guardado especificamente para cobrir imprevistos',
                    'C' => 'Um empréstimo que você pede para amigos quando falta dinheiro',
                    'D' => 'Dinheiro reservado exclusivamente para despesas de lazer no fim de semana'
                ],
                'correta' => 'B',
                'explicacao' => 'A reserva de emergência serve para cobrir imprevistos (como conserto de equipamento ou medicamentos) sem necessidade de endividamento.'
            ],
            [
                'enunciado' => 'Qual é a famosa "Regra dos 10%" para quem recebe mesada ou o primeiro salário?',
                'opcoes' => [
                    'A' => 'Gastar 90% no primeiro dia e torcer para sobrar 10%',
                    'B' => 'Guardar pelo menos 10% assim que o dinheiro entra, antes de gastar qualquer coisa',
                    'C' => 'Emprestar 10% para colegas próximos',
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
                    'C' => 'Ele diminui por causa da inflação (os preços de bens e serviços sobem)',
                    'D' => 'Ele dobra de valor automaticamente'
                ],
                'correta' => 'C',
                'explicacao' => 'A inflação faz com que os produtos fiquem mais caros. Dinheiro parado sem rendimento perde poder de compra.'
            ]
        ]
    ],
    2 => [
        'titulo' => 'Consumo Consciente',
        'nivel' => 'Básico',
        'xp' => 25,
        'icone' => '🛒',
        'perguntas' => [
            [
                'enunciado' => 'Antes de comprar um item por impulso (como uma peça de roupa cara ou acessório digital), qual é a atitude mais inteligente?',
                'opcoes' => [
                    'A' => 'Comprar na mesma hora para aproveitar a empolgação do momento',
                    'B' => 'Aplicar a regra das 48 horas: esperar 2 dias para avaliar se você realmente precisa daquilo',
                    'C' => 'Parcelar no cartão de crédito no maior número de vezes possível',
                    'D' => 'Pedir dinheiro emprestado'
                ],
                'correta' => 'B',
                'explicacao' => 'Esperar 24h a 48h antes de comprar reduz o impulso emocional e evita o arrependimento financeiro.'
            ],
            [
                'enunciado' => 'Qual a principal diferença entre "Querer" e "Precisar"?',
                'opcoes' => [
                    'A' => 'Não existe diferença, tudo o que desejamos é essencial',
                    'B' => 'Precisar envolve itens essenciais (transporte, saúde, alimentação); Querer é desejo (item de grife, lazer supérfluo)',
                    'C' => 'Precisar é sempre mais caro do que Querer',
                    'D' => 'Querer se aplica apenas a adultos e Precisar apenas a jovens'
                ],
                'correta' => 'B',
                'explicacao' => 'Distinguir necessidade de desejo é a principal chave para manter o orçamento equilibrado todo mês.'
            ],
            [
                'enunciado' => 'Você quer comprar um computador ou celular novo. Qual estratégia é mais saudável financeiramente?',
                'opcoes' => [
                    'A' => 'Juntar o valor mês a mês em uma meta e negociar desconto no pagamento à vista (Pix)',
                    'B' => 'Parcelar em 24x no carnê com juros altos',
                    'C' => 'Utilizar o cheque especial',
                    'D' => 'Pegar o cartão de crédito emprestado sem planejamento de pagamento'
                ],
                'correta' => 'A',
                'explicacao' => 'Ao planejar e pagar à vista, você evita juros e frequentemente obtém descontos de 5% a 15% no Pix.'
            ]
        ]
    ],
    3 => [
        'titulo' => 'Juros e Investimentos',
        'nivel' => 'Intermediário',
        'xp' => 30,
        'icone' => '📈',
        'perguntas' => [
            [
                'enunciado' => 'O que são "Juros Compostos" nos investimentos?',
                'opcoes' => [
                    'A' => 'Juros que o banco cobra quando você atrasa o pagamento de uma conta',
                    'B' => 'Juros sobre juros: o rendimento acumulado passa a gerar novos rendimentos ao longo dos meses',
                    'C' => 'Uma tarifa fixa cobrada para abrir uma conta bancária',
                    'D' => 'Um imposto cobrado em compras internacionais'
                ],
                'correta' => 'B',
                'explicacao' => 'Nos juros compostos, o rendimento de cada mês se soma ao capital principal e gera novos juros no mês seguinte.'
            ],
            [
                'enunciado' => 'Qual é o maior risco dos juros do "Rotativo do Cartão de Crédito" ao atrasar ou pagar apenas o mínimo da fatura?',
                'opcoes' => [
                    'A' => 'Nenhum risco, o banco perdoa o saldo devedor no final do ano',
                    'B' => 'As taxas anuais são extremamente elevadas, transformando dívidas pequenas em uma bola de neve',
                    'C' => 'Apenas a perda de pontos no programa de fidelidade',
                    'D' => 'Apenas o bloqueio temporário de assinaturas digitais'
                ],
                'correta' => 'B',
                'explicacao' => 'O rotativo do cartão possui uma das taxas mais altas do mercado. Uma dívida pequena pode multiplicar-se rapidamente em poucos meses.'
            ],
            [
                'enunciado' => 'O que é a taxa SELIC mencionada nos noticiários econômicos?',
                'opcoes' => [
                    'A' => 'A taxa básica de juros da economia brasileira definida pelo Banco Central',
                    'B' => 'Um aplicativo de transferências instantâneas',
                    'C' => 'O nome da moeda digital brasileira',
                    'D' => 'Uma tarifa cobrada apenas em compras de supermercado'
                ],
                'correta' => 'A',
                'explicacao' => 'A Selic é a taxa básica de juros: ela influencia diretamente o rendimento da renda fixa e o custo dos empréstimos no país.'
            ]
        ]
    ],
    4 => [
        'titulo' => 'Primeiro Salário & Vida Adulta',
        'nivel' => 'Vida Adulta',
        'xp' => 35,
        'icone' => '💼',
        'perguntas' => [
            [
                'enunciado' => 'Ao receber seu primeiro contracheque de estágio, Jovem Aprendiz ou emprego formal, qual é a diferença entre salário bruto e salário líquido?',
                'opcoes' => [
                    'A' => 'Salário bruto é o valor combinado antes dos descontos legais (como INSS); salário líquido é o valor que efetivamente cai na sua conta',
                    'B' => 'Salário líquido é sempre maior que o salário bruto por conta dos impostos',
                    'C' => 'Salário bruto é pago apenas em espécie e o líquido por transferência bancária',
                    'D' => 'Não existe diferença prática entre os dois valores no orçamento'
                ],
                'correta' => 'A',
                'explicacao' => 'Planeje seus gastos sempre com base no salário líquido, pois o bruto sofre descontos obrigatórios (como o INSS) antes do depósito.'
            ],
            [
                'enunciado' => 'Você recebe uma mensagem urgente pedindo um Pix imediato de um suposto conhecido ou vê uma oferta de crédito fácil com juros de 20% ao mês. Qual é a postura segura?',
                'opcoes' => [
                    'A' => 'Realizar a transferência imediatamente para resolver o pedido rápido',
                    'B' => 'Confirmar a identidade por ligação ou vídeo antes de transferir e recusar ofertas de crédito com juros abusivos',
                    'C' => 'Informar a senha do aplicativo bancário para agilizar a análise do crédito',
                    'D' => 'Contratar o empréstimo sem verificar o Custo Efetivo Total (CET)'
                ],
                'correta' => 'B',
                'explicacao' => 'Golpes digitais exploram senso de urgência. Sempre confirme por outro canal antes de enviar um Pix e analise o CET antes de contratar crédito.'
            ],
            [
                'enunciado' => 'Ao iniciar um trabalho freelance ou pequeno negócio paralelo aos estudos, como organizar o dinheiro recebido?',
                'opcoes' => [
                    'A' => 'Misturar tudo na conta pessoal e gastar conforme o saldo disponível',
                    'B' => 'Separar o caixa do negócio do dinheiro pessoal, registrando custos, lucro e reservando parte para reinvestimento',
                    'C' => 'Usar o limite do cartão pessoal para pagar fornecedores sem registro',
                    'D' => 'Considerar que todo o valor que entra no caixa representa lucro livre'
                ],
                'correta' => 'B',
                'explicacao' => 'Separar finanças pessoais e profissionais evita confundir faturamento com lucro real e protege sua reserva financeira.'
            ]
        ]
    ]
];

$quiz = $quizzes_mock[$quiz_id] ?? $quizzes_mock[1];
$quiz_id = isset($quizzes_mock[$quiz_id]) ? $quiz_id : 1;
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
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            border: 1px solid #e2e8f0;
        }

        .quiz-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .quiz-voltar {
            text-decoration: none;
            color: #64748b;
            font-weight: 600;
            font-size: 0.88rem;
            transition: color 0.15s ease;
        }

        .quiz-voltar:hover {
            color: #0f172a;
        }

        .quiz-badges {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quiz-nivel-tag {
            font-size: 0.76rem;
            font-weight: 600;
            color: #64748b;
            padding: 4px 10px;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .quiz-xp {
            color: #0f172a;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.78rem;
        }

        .quiz-header-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .quiz-header-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .quiz-header-title h2 {
            color: #0f172a;
            margin: 0;
            font-size: 1.38rem;
            font-weight: 800;
            letter-spacing: -0.01em;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .progress-bar {
            height: 6px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .progress-fill {
            height: 100%;
            background: #0f172a;
            width: 0%;
            border-radius: 999px;
            transition: width 0.3s ease;
        }

        .pergunta-titulo {
            color: #0f172a;
            margin-bottom: 20px;
            font-size: 1.12rem;
            font-weight: 700;
            line-height: 1.45;
        }

        .opcao-btn {
            width: 100%;
            text-align: left;
            padding: 15px 18px;
            margin-bottom: 10px;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.94rem;
            line-height: 1.4;
            cursor: pointer;
            transition: all 0.16s ease;
            display: flex;
            align-items: center;
            gap: 14px;
            color: #1e293b;
        }

        .opcao-letra {
            width: 30px;
            height: 30px;
            min-width: 30px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.82rem;
            color: #475569;
            transition: all 0.16s ease;
        }

        .opcao-btn:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .opcao-btn.correta {
            background: #ecfdf5 !important;
            border-color: #10b981 !important;
            color: #065f46 !important;
            font-weight: 600;
        }

        .opcao-btn.correta .opcao-letra {
            background: #10b981 !important;
            border-color: #10b981 !important;
            color: #ffffff !important;
        }

        .opcao-btn.incorreta {
            background: #fef2f2 !important;
            border-color: #f87171 !important;
            color: #991b1b !important;
        }

        .opcao-btn.incorreta .opcao-letra {
            background: #ef4444 !important;
            border-color: #ef4444 !important;
            color: #ffffff !important;
        }

        .feedback-box {
            display: none;
            padding: 15px 18px;
            border-radius: 12px;
            margin-top: 16px;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .feedback-box.correto {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .feedback-box.incorreto {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .btn-proximo {
            display: none;
            margin-top: 18px;
            width: 100%;
            padding: 13px 18px;
            background: #0f172a;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.18s ease;
        }

        .btn-proximo:hover {
            background: #1e293b;
        }

        /* Tela Final Minimalista */
        .final-screen {
            display: none;
            text-align: center;
            padding: 20px 8px 8px 8px;
        }

        .final-check {
            width: 56px;
            height: 56px;
            margin: 0 auto 14px auto;
            border-radius: 50%;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #059669;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .final-title {
            color: #0f172a;
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }

        .final-msg {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .final-xp-pill {
            display: inline-block;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            padding: 10px 20px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 26px;
        }

        .final-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-final-primary {
            background: #0f172a;
            color: #ffffff;
            padding: 11px 22px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: background 0.18s ease;
        }

        .btn-final-primary:hover {
            background: #1e293b;
        }

        .btn-final-secondary {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 11px 22px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .btn-final-secondary:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        @media (max-width: 640px) {
            .quiz-container {
                padding: 22px 18px;
            }
        }
    </style>
</head>
<body>

    <div class="container container-estreito">
        <?php include 'header.php'; ?>

        <div class="quiz-container">
            <div class="quiz-topbar">
                <a href="quizzes.php" class="quiz-voltar">← Voltar para Desafios</a>
                <div class="quiz-badges">
                    <span class="quiz-nivel-tag"><?php echo htmlspecialchars($quiz['nivel']); ?></span>
                    <span class="quiz-xp">+<?php echo $quiz['xp']; ?> XP</span>
                </div>
            </div>

            <div class="quiz-header-title">
                <span class="quiz-header-icon"><?php echo $quiz['icone']; ?></span>
                <h2><?php echo htmlspecialchars($quiz['titulo']); ?></h2>
            </div>

            <div class="progress-label">
                <span id="progress-texto">Pergunta 1 de <?php echo count($quiz['perguntas']); ?></span>
                <span id="score-texto">Acertos: 0</span>
            </div>
            <div class="progress-bar">
                <div id="progress" class="progress-fill"></div>
            </div>

            <!-- Pergunta Atual -->
            <div id="quiz-screen">
                <h3 id="pergunta-titulo" class="pergunta-titulo"></h3>
                <div id="opcoes-container"></div>
                <div id="feedback" class="feedback-box"></div>
                <button id="btn-proximo" class="btn-proximo" onclick="proximaPergunta()">Próxima Pergunta →</button>
            </div>

            <!-- Tela de Conclusão Minimalista -->
            <div id="final-screen" class="final-screen">
                <div class="final-check">✓</div>
                <h2 class="final-title">Desafio concluído</h2>
                <p id="final-msg" class="final-msg"></p>
                <div class="final-xp-pill">
                    +<?php echo $quiz['xp']; ?> XP conquistados
                </div>
                <div class="final-actions">
                    <a href="quizzes.php" class="btn-final-primary">Voltar para a Trilha</a>
                    <a href="metas.php" class="btn-final-secondary">Ir para Minhas Metas</a>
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

            const progresso = (indiceAtual / perguntas.length) * 100;
            document.getElementById('progress').style.width = progresso + '%';

            document.getElementById('pergunta-titulo').innerText = `${indiceAtual + 1}. ${q.enunciado}`;
            document.getElementById('progress-texto').innerText = `Pergunta ${indiceAtual + 1} de ${perguntas.length}`;
            document.getElementById('score-texto').innerText = `Acertos: ${acertos}`;

            const container = document.getElementById('opcoes-container');
            container.innerHTML = '';

            Object.keys(q.opcoes).forEach(chave => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'opcao-btn';
                btn.innerHTML = `<span class="opcao-letra">${chave}</span><span>${q.opcoes[chave]}</span>`;
                btn.onclick = () => responder(chave, q.correta, q.explicacao, btn);
                container.appendChild(btn);
            });

            document.getElementById('feedback').style.display = 'none';
            const btnProx = document.getElementById('btn-proximo');
            btnProx.style.display = 'none';
            btnProx.innerText = (indiceAtual === perguntas.length - 1) ? 'Finalizar Desafio →' : 'Próxima Pergunta →';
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
                feedback.innerHTML = `<strong>✓ Resposta correta.</strong><br>${explicacao}`;
            } else {
                elementoClicado.classList.add('incorreta');
                feedback.className = 'feedback-box incorreto';
                feedback.innerHTML = `<strong>✕ Resposta incorreta.</strong><br>${explicacao}`;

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
            document.getElementById('final-msg').innerText = `Você acertou ${acertos} de ${perguntas.length} questões neste desafio.`;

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

        carregarPergunta();
    </script>
</body>
</html>
