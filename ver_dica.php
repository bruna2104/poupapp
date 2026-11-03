<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;

// Endpoint para premiar XP ao concluir leitura
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['concluir_dica'])) {
    $xp_dica = 10;
    if ($pdo && $usuario_id) {
        $stmt = $pdo->prepare("UPDATE usuarios SET xp = xp + ? WHERE id = ?");
        $stmt->execute([$xp_dica, $usuario_id]);
    }
    $_SESSION['usuario_xp'] = ($_SESSION['usuario_xp'] ?? 0) + $xp_dica;
    echo json_encode(['sucesso' => true, 'novo_xp' => $_SESSION['usuario_xp']]);
    exit;
}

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
    ]
];

$id_dica = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$dica = $dicas_conteudo[$id_dica] ?? $dicas_conteudo[1];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($dica['titulo']); ?> - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .conteudo-box {
            background: #ffffff;
            border-radius: 16px;
            padding: 32px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            margin-top: 15px;
        }
        .meta-dica {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }
        .badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .paragrafo-dica {
            color: #334155;
            font-size: 1.05rem;
            line-height: 1.7;
            margin-bottom: 18px;
        }
        .btn-voltar {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--azul);
            font-weight: 700;
            text-decoration: none;
            margin-bottom: 15px;
        }
        .btn-voltar:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="container container-estreito">
        <?php include 'header.php'; ?>

        <main>
            <a href="dicas.php" class="btn-voltar">← Voltar para as Dicas</a>

            <div class="conteudo-box">
                <div class="meta-dica">
                    <span style="font-size: 2.2rem;"><?php echo $dica['icone']; ?></span>
                    <div>
                        <span class="badge"><?php echo htmlspecialchars($dica['categoria']); ?></span>
                        <span style="font-size: 0.85rem; color: #94a3b8; margin-left: 10px; font-weight: 600;">🕒 <?php echo $dica['tempo']; ?></span>
                    </div>
                </div>

                <h2 style="font-size: 1.8rem; color: #0f172a; margin: 0 0 20px 0; line-height: 1.3;">
                    <?php echo htmlspecialchars($dica['titulo']); ?>
                </h2>

                <div class="texto-completo">
                    <?php foreach ($dica['texto'] as $p): ?>
                        <p class="paragrafo-dica"><?php echo htmlspecialchars($p); ?></p>
                    <?php endforeach; ?>
                </div>

                <!-- Desafio Prático -->
                <div class="desafio-box">
                    <div class="desafio-header">
                        <span>📌</span> DESAFIO PRÁTICO DO DIA
                    </div>
                    <p class="desafio-texto">
                        <?php echo htmlspecialchars($dica['desafio']); ?>
                    </p>
                </div>

                <!-- Botões de Ação -->
                <div class="actions-container">
                    <a href="dicas.php" class="btn-ver-mais">← Outras dicas</a>
                    <button id="btn-concluir" onclick="marcarConcluido(this)" class="btn-concluida">
                        ✓ Concluir leitura (+10 XP)
                    </button>
                </div>
            </div>
        </main>
    </div>

    <script>
    function marcarConcluido(btn) {
        btn.disabled = true;
        btn.innerText = "⏳ Gravando progresso...";

        const formData = new FormData();
        formData.append('concluir_dica', '1');

        fetch('ver_dica.php?id=<?php echo $id_dica; ?>', {
            method: 'POST',
            body: formData
        }).then(r => r.json()).then(data => {
            btn.style.backgroundColor = "#16a34a";
            btn.innerText = "🎉 Dica Concluída! (+10 XP)";
            setTimeout(() => {
                alert("Parabéns! Você ganhou +10 XP por concluir esta leitura!");
            }, 200);
        }).catch(err => {
            btn.style.backgroundColor = "#16a34a";
            btn.innerText = "🎉 Dica Concluída!";
        });
    }
    </script>
</body>
</html>
