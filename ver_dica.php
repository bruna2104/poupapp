<?php
require_once 'conexao.php';

$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

$dicas_conteudo = [
    1 => [
        'titulo' => 'Monte seu Fundo de Emergência',
        'categoria' => 'Poupança',
        'tempo' => '3 min de leitura',
        'icone' => '🛡️',
        'texto' => [
            'O celular quebrou. A bicicleta furou. Uma emergência de saúde apareceu. Situações assim acontecem com todo mundo, e a diferença entre quem entra em dívida e quem resolve tranquilamente é uma só: o fundo de emergência.',
            'Um fundo de emergência é um dinheiro guardado especificamente para cobrir imprevistos. Para quem estuda e mora com os pais ou tem suas primeiras despesas, começar com R$ 100 a R$ 300 já faz uma diferença enorme.',
            'Esse dinheiro precisa estar em um lugar seguro e de fácil acesso — como a conta poupança ou um CDB com liquidez diária. Não adianta guardar em um investimento travado que demora dias para resgatar. Emergência não avisa.',
            'O fundo de emergência é sempre a prioridade número 1 antes de qualquer outro objetivo de consumo. Com ele, você enfrenta as surpresas da vida sem estresse — e sem pedir dinheiro emprestado.'
        ],
        'desafio' => 'Defina sua primeira meta de fundo de emergência no PoupApp (ex: R$ 150). Guarde os primeiros R$ 10 hoje mesmo!'
    ],
    2 => [
        'titulo' => 'Querer vs. Precisar',
        'categoria' => 'Consumo',
        'tempo' => '2 min de leitura',
        'icone' => '🛒',
        'texto' => [
            'Antes de passar o cartão ou pagar qualquer coisa, existe uma pergunta poderosa que pode te salvar de muitos arrependimentos: "Eu realmente preciso disso ou eu só quero?"',
            'Precisar é uma necessidade básica: alimentação, transporte escolar, materiais essenciais. Querer é um desejo: o tênis de marca que o influencer usou, a skin do jogo, o lanche gourmet só porque todo mundo pediu.',
            'O problema é que nossa mente é mestre em disfarçar desejos como necessidades.',
            'Uma técnica simples: para compras acima de R$ 30, espere 48 horas. Se depois de 2 dias você ainda quer — e tem o dinheiro sem se endividar — vá em frente. Mas em 9 de cada 10 vezes, a vontade imediata passa.'
        ],
        'desafio' => 'Anote as últimas 3 coisas em que você gastou dinheiro. Escreva ao lado: era necessidade ou desejo? Quanto teria sobrado?'
    ],
    3 => [
        'titulo' => 'Orçamento em 3 Passos',
        'categoria' => 'Planejamento',
        'tempo' => '4 min de leitura',
        'icone' => '📋',
        'texto' => [
            'Você já chegou no meio do mês sem saber onde foi parar a sua mesada? Esse é o sinal claro de que você precisa de clareza financeira.',
            'Passo 1 — Entradas: anote tudo que entra (mesada, freelance, jovem aprendiz, presentes em dinheiro).',
            'Passo 2 — Saídas: durante 15 dias, anote absolutamente tudo: a bala de R$ 1, o lanche, a passagem, a assinatura de streaming. Você vai se surpreender com o que consome seu dinheiro.',
            'Passo 3 — Decisão: compare o que entra com o que sai e direcione pelo menos 20% para a sua meta antes de gastar com o resto.'
        ],
        'desafio' => 'Pegue o bloco de notas do celular e anote todos os seus gastos dos próximos 7 dias. No fim da semana, veja o total!'
    ],
    4 => [
        'titulo' => 'Pesquise Antes de Comprar',
        'categoria' => 'Consumo',
        'tempo' => '2 min de leitura',
        'icone' => '🔍',
        'texto' => [
            'O mesmo fone de ouvido, tênis ou livro pode custar até 40% mais caro dependendo da loja ou do dia da semana.',
            'Antes de comprar, consulte pelo menos 3 fontes: uma loja física e dois marketplaces online. Use comparadores de preço como Buscapé ou Zoom.',
            'E nunca se esqueça de checar cupons de desconto e a opção de pagamento à vista (Pix), que costuma dar de 5% a 10% de abatimento.'
        ],
        'desafio' => 'Escolha um item que você quer muito comprar e compare o preço dele em 3 lugares diferentes. Anote a diferença!'
    ],
    5 => [
        'titulo' => 'O Poder dos Pequenos Hábitos',
        'categoria' => 'Hábitos',
        'tempo' => '3 min de leitura',
        'icone' => '⚡',
        'texto' => [
            'R$ 3 por dia parece insignificante. Mas em 1 ano letivo (300 dias), são R$ 900 economizados!',
            'Grandes conquistas financeiras não dependem de você ganhar uma fortuna, dependem da constância com que você economiza.',
            'Tornar o hábito automático (guardar logo no primeiro dia) elimina o cansaço da força de vontade.'
        ],
        'desafio' => 'Use o nosso Simulador do Futuro para ver quanto R$ 2, R$ 5 ou R$ 10 por dia rendem até o final do Ensino Médio!'
    ],
    6 => [
        'titulo' => 'Metas SMART para Poupança',
        'categoria' => 'Planejamento',
        'tempo' => '3 min de leitura',
        'icone' => '🎯',
        'texto' => [
            'Dizer "quero guardar mais dinheiro" não funciona porque seu cérebro não sabe o que fazer com isso.',
            'Uma meta precisa ser Específica, Mensurável, Atingível, Relevante e ter Prazo.',
            'Exemplo ruim: "Quero juntar dinheiro". Exemplo SMART: "Vou guardar R$ 30 por mês da minha mesada durante 10 meses para comprar um tênis de R$ 300 no Natal."'
        ],
        'desafio' => 'Transforme um desejo seu em uma meta SMART e cadastre na aba Minhas Metas!'
    ],
    7 => [
        'titulo' => 'Uso Inteligente do Cartão',
        'categoria' => 'Consumo',
        'tempo' => '3 min de leitura',
        'icone' => '💳',
        'texto' => [
            'O cartão de crédito não é renda extra, é apenas um meio de pagamento com dinheiro emprestado.',
            'A regra de ouro: nunca gaste no cartão mais do que você já tem garantido para pagar na fatura.',
            'Nunca pague o "mínimo da fatura" — os juros do rotativo no Brasil são os maiores do mundo e viram uma bola de neve em semanas.'
        ],
        'desafio' => 'Pergunte aos seus pais ou responsáveis como eles organizam a fatura do cartão de crédito deles e converse sobre o tema.'
    ],
    8 => [
        'titulo' => 'Primeiros Passos nos Investimentos',
        'categoria' => 'Investimentos',
        'tempo' => '4 min de leitura',
        'icone' => '📈',
        'texto' => [
            'Investir é colocar o seu dinheiro para render juros a seu favor em vez de pagar juros aos outros.',
            'Para quem está no Ensino Médio, os melhores primeiros passos são investimentos de Renda Fixa seguros (Tesouro Selic ou CDBs com liquidez diária que rendem 100% do CDI).',
            'Eles rendem mais que a poupança tradicional e protegem seu poder de compra contra a inflação.'
        ],
        'desafio' => 'Faça o Quiz de Juros e Investimentos no PoupApp para testar seu conhecimento!'
    ],
    9 => [
        'titulo' => 'Primeiro Salário & Conta Digital sem Taxas',
        'categoria' => 'Vida Adulta',
        'tempo' => '3 min de leitura',
        'icone' => '💼',
        'texto' => [
            'Receber o primeiro pagamento de estágio, jovem aprendiz ou primeiro emprego formal marca uma virada importante: é o momento em que você passa a tomar decisões financeiras com autonomia.',
            'O primeiro passo é escolher uma conta digital ou conta jovem sem taxa de manutenção nem anuidade escondida. Antes de abrir, confira se transferências via Pix, emissão de boletos e cartão de débito são gratuitos, além da existência de rendimento automático do saldo.',
            'Ao olhar seu primeiro contracheque, entenda a diferença entre salário bruto (valor total registrado) e salário líquido (o que realmente cai na conta após descontos legais como INSS ou vale-transporte). Planeje seus gastos exclusivamente com base no valor líquido.',
            'Desconfie de ofertas de limite de crédito pré-aprovado ou cheque especial logo nos primeiros meses. Limite alto não é aumento de renda — trate a entrada fixa com disciplina e separe o percentual da sua reserva ou meta no mesmo dia em que o pagamento cair.'
        ],
        'desafio' => 'Verifique as tarifas da sua conta atual (ou simule uma conta digital gratuita) e defina qual percentual do seu primeiro pagamento irá direto para sua meta no PoupApp.'
    ]
];

$id_dica = isset($_GET['id']) ? (int)$_GET['id'] : 1;
if (!isset($dicas_conteudo[$id_dica])) {
    $id_dica = 1;
}

if (!isset($_SESSION['dicas_lidas']) || !is_array($_SESSION['dicas_lidas'])) {
    $_SESSION['dicas_lidas'] = [];
}

// Endpoint para premiar XP ao concluir leitura (sem duplicar XP para mesma dica)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['concluir_dica'])) {
    header('Content-Type: application/json; charset=utf-8');

    $id_post = isset($_POST['id_dica']) ? (int)$_POST['id_dica'] : $id_dica;
    if (!isset($dicas_conteudo[$id_post])) {
        $id_post = $id_dica;
    }

    $xp_atual = $usuario_atual ? (int)$usuario_atual['xp'] : (int)($_SESSION['usuario_xp'] ?? 0);

    if (!empty($_SESSION['dicas_lidas'][$id_post])) {
        echo json_encode([
            'sucesso' => true,
            'ja_lida' => true,
            'xp_ganho' => 0,
            'novo_xp' => $xp_atual
        ]);
        exit;
    }

    $xp_dica = 10;
    if ($pdo && $usuario_id) {
        $stmt = $pdo->prepare("UPDATE usuarios SET xp = xp + ? WHERE id = ?");
        $stmt->execute([$xp_dica, $usuario_id]);
    }

    $_SESSION['dicas_lidas'][$id_post] = true;
    $novo_xp = $xp_atual + $xp_dica;
    $_SESSION['usuario_xp'] = $novo_xp;

    echo json_encode([
        'sucesso' => true,
        'ja_lida' => false,
        'xp_ganho' => $xp_dica,
        'novo_xp' => $novo_xp
    ]);
    exit;
}

header('Content-Type: text/html; charset=utf-8');

$dica = $dicas_conteudo[$id_dica];
$ja_concluida = !empty($_SESSION['dicas_lidas'][$id_dica]);

$ids_disponiveis = array_keys($dicas_conteudo);
$pos_atual = array_search($id_dica, $ids_disponiveis, true);
$proximo_id = ($pos_atual !== false && isset($ids_disponiveis[$pos_atual + 1]))
    ? $ids_disponiveis[$pos_atual + 1]
    : $ids_disponiveis[0];
$proxima_dica = $dicas_conteudo[$proximo_id];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($dica['titulo']); ?> - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .article-nav-top {
            margin-bottom: 18px;
        }

        .btn-voltar {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475569;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .btn-voltar:hover {
            color: #0f172a;
        }

        .conteudo-box {
            background: #ffffff;
            border-radius: 18px;
            padding: 36px 40px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }

        .meta-dica {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .meta-icon {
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

        .meta-info {
            font-size: 0.82rem;
            font-weight: 600;
            color: #64748b;
            letter-spacing: 0.01em;
        }

        .article-title {
            font-size: 1.9rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 24px 0;
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .texto-completo {
            margin-bottom: 28px;
        }

        .paragrafo-dica {
            color: #334155;
            font-size: 1.04rem;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        .paragrafo-dica:last-child {
            margin-bottom: 0;
        }

        /* Desafio Prático Minimalista (RF-05) */
        .desafio-editorial {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 3px solid #0f172a;
            border-radius: 0 12px 12px 0;
            padding: 20px 22px;
            margin-bottom: 28px;
        }

        .desafio-editorial-label {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #0f172a;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .desafio-editorial-texto {
            color: #334155;
            font-size: 0.96rem;
            line-height: 1.65;
            margin: 0;
        }

        /* Feedback Inline (RF-05) */
        .feedback-leitura {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .feedback-leitura.show {
            display: flex;
        }

        .feedback-leitura.info {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #334155;
        }

        /* Ações e Rodapé Editorial */
        .actions-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 22px;
            border-bottom: 1px solid #f1f5f9;
        }

        .btn-ver-mais {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            padding: 11px 18px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .btn-ver-mais:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .btn-concluida {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 12px 22px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.18s ease, transform 0.1s ease;
        }

        .btn-concluida:hover:not(:disabled) {
            background: #1e293b;
        }

        .btn-concluida:active:not(:disabled) {
            transform: scale(0.99);
        }

        .btn-concluida.concluido,
        .btn-concluida:disabled {
            background: #059669;
            color: #ffffff;
            cursor: default;
        }

        .next-reading-footer {
            padding-top: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .next-reading-hint {
            font-size: 0.82rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .next-reading-link {
            font-size: 0.88rem;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
        }

        .next-reading-link:hover {
            color: #334155;
            text-decoration: underline;
        }

        @media (max-width: 640px) {
            .conteudo-box {
                padding: 24px 20px;
            }
            .article-title {
                font-size: 1.5rem;
            }
            .actions-container {
                flex-direction: column-reverse;
                align-items: stretch;
            }
            .btn-concluida,
            .btn-ver-mais {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <div class="container container-estreito">
        <?php include 'header.php'; ?>

        <main>
            <div class="article-nav-top">
                <a href="dicas.php" class="btn-voltar">← Voltar para os guias</a>
            </div>

            <article class="conteudo-box">
                <div class="meta-dica">
                    <div class="meta-icon"><?php echo $dica['icone']; ?></div>
                    <span class="meta-info">
                        <?php echo htmlspecialchars($dica['categoria']); ?> • <?php echo htmlspecialchars($dica['tempo']); ?>
                    </span>
                </div>

                <h2 class="article-title">
                    <?php echo htmlspecialchars($dica['titulo']); ?>
                </h2>

                <div class="texto-completo">
                    <?php foreach ($dica['texto'] as $p): ?>
                        <p class="paragrafo-dica"><?php echo htmlspecialchars($p); ?></p>
                    <?php endforeach; ?>
                </div>

                <!-- Desafio Prático Minimalista -->
                <div class="desafio-editorial">
                    <div class="desafio-editorial-label">
                        <span>📌</span> Desafio Prático
                    </div>
                    <p class="desafio-editorial-texto">
                        <?php echo htmlspecialchars($dica['desafio']); ?>
                    </p>
                </div>

                <!-- Feedback Inline de Conclusão -->
                <div id="feedback-leitura" class="feedback-leitura" role="status" aria-live="polite"></div>

                <!-- Botões de Ação -->
                <div class="actions-container">
                    <a href="dicas.php" class="btn-ver-mais">← Outros guias</a>
                    <button id="btn-concluir"
                            type="button"
                            onclick="marcarConcluido(this)"
                            class="btn-concluida <?php echo $ja_concluida ? 'concluido' : ''; ?>"
                            <?php echo $ja_concluida ? 'disabled' : ''; ?>>
                        <?php echo $ja_concluida ? '✓ Concluído' : '✓ Concluir leitura (+10 XP)'; ?>
                    </button>
                </div>

                <!-- Fluxo Contínuo -->
                <div class="next-reading-footer">
                    <span class="next-reading-hint">Continue sua trilha de leitura</span>
                    <a href="ver_dica.php?id=<?php echo $proximo_id; ?>" class="next-reading-link">
                        Próxima leitura: <?php echo htmlspecialchars($proxima_dica['titulo']); ?> →
                    </a>
                </div>
            </article>
        </main>
    </div>

    <script>
    function marcarConcluido(btn) {
        if (btn.disabled) {
            return;
        }

        btn.disabled = true;
        btn.textContent = "Gravando progresso...";

        const formData = new FormData();
        formData.append('concluir_dica', '1');
        formData.append('id_dica', '<?php echo $id_dica; ?>');

        fetch('ver_dica.php?id=<?php echo $id_dica; ?>', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            const feedback = document.getElementById('feedback-leitura');
            btn.classList.add('concluido');
            btn.textContent = "✓ Concluído";

            if (feedback) {
                feedback.classList.remove('info');
                if (data && data.ja_lida) {
                    feedback.classList.add('show', 'info');
                    feedback.textContent = "Este guia já estava registrado como concluído na sua sessão.";
                } else {
                    feedback.classList.add('show');
                    feedback.textContent = "✓ Leitura concluída! Você recebeu +10 XP pelo seu progresso.";
                }
            }

            if (data && typeof data.novo_xp === 'number') {
                const xpTag = document.querySelector('.xp-tag');
                if (xpTag) {
                    xpTag.textContent = "⭐ " + data.novo_xp + " XP";
                }
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.textContent = "✓ Concluir leitura (+10 XP)";
            const feedback = document.getElementById('feedback-leitura');
            if (feedback) {
                feedback.classList.add('show', 'info');
                feedback.textContent = "Não foi possível salvar agora. Tente novamente em instantes.";
            }
        });
    }
    </script>
</body>
</html>
