<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$dicas = [
    [
        'id' => 1,
        'titulo' => 'Monte seu Fundo de Emergência',
        'subtitulo' => 'A rede de segurança que todo mundo precisa ter antes de qualquer coisa',
        'categoria' => 'Poupança',
        'badge_cor' => '#dcfce7',
        'badge_texto' => '#15803d',
        'borda_cor' => 'var(--verde)',
        'icone' => '🛡️',
        'tempo' => '3 min'
    ],
    [
        'id' => 2,
        'titulo' => 'Querer vs. Precisar',
        'subtitulo' => 'A pergunta de R$ 1 milhão que você deve fazer antes de toda compra',
        'categoria' => 'Consumo',
        'badge_cor' => '#dbeafe',
        'badge_texto' => '#1d4ed8',
        'borda_cor' => '#3b82f6',
        'icone' => '🛒',
        'tempo' => '2 min'
    ],
    [
        'id' => 3,
        'titulo' => 'Orçamento em 3 Passos',
        'subtitulo' => 'Pare de achar que não sobra nada — descubra onde seu dinheiro vai',
        'categoria' => 'Planejamento',
        'badge_cor' => '#fef3c7',
        'badge_texto' => '#b45309',
        'borda_cor' => 'var(--laranja)',
        'icone' => '📋',
        'tempo' => '4 min'
    ],
    [
        'id' => 4,
        'titulo' => 'Pesquise Antes de Comprar',
        'subtitulo' => 'Pagar menos pelo mesmo produto é uma habilidade que se aprende',
        'categoria' => 'Consumo',
        'badge_cor' => '#dbeafe',
        'badge_texto' => '#1d4ed8',
        'borda_cor' => '#3b82f6',
        'icone' => '🔍',
        'tempo' => '2 min'
    ],
    [
        'id' => 5,
        'titulo' => 'O Poder dos Pequenos Hábitos',
        'subtitulo' => 'Como mudanças minúsculas criam resultados financeiros gigantes',
        'categoria' => 'Hábitos',
        'badge_cor' => '#fee2e2',
        'badge_texto' => '#b91c1c',
        'borda_cor' => '#ef4444',
        'icone' => '⚡',
        'tempo' => '3 min'
    ],
    [
        'id' => 6,
        'titulo' => 'Metas SMART para Poupança',
        'subtitulo' => 'Por que \'quero economizar mais\' é uma meta que nunca funciona',
        'categoria' => 'Planejamento',
        'badge_cor' => '#fef3c7',
        'badge_texto' => '#b45309',
        'borda_cor' => 'var(--laranja)',
        'icone' => '🎯',
        'tempo' => '3 min'
    ],
    [
        'id' => 7,
        'titulo' => 'Uso Inteligente do Cartão',
        'subtitulo' => 'Transforme o cartão em aliado e evite a armadilha do juro rotativo',
        'categoria' => 'Consumo',
        'badge_cor' => '#dbeafe',
        'badge_texto' => '#1d4ed8',
        'borda_cor' => '#3b82f6',
        'icone' => '💳',
        'tempo' => '3 min'
    ],
    [
        'id' => 8,
        'titulo' => 'Primeiros Passos nos Investimentos',
        'subtitulo' => 'Entenda como fazer o dinheiro trabalhar para você sem complicações',
        'categoria' => 'Investimentos',
        'badge_cor' => '#f3e8ff',
        'badge_texto' => '#7e22ce',
        'borda_cor' => '#a855f7',
        'icone' => '📈',
        'tempo' => '4 min'
    ]
];
$destaque = $dicas[0];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dicas Financeiras - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .card-destaque {
            background: linear-gradient(135deg, var(--azul) 0%, var(--azul-escuro) 100%);
            border-radius: 16px;
            padding: 24px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            text-decoration: none;
            display: block;
            transition: transform 0.2s;
        }
        .card-destaque:hover {
            transform: translateY(-2px);
        }
        .tag-destaque {
            color: #cbd5e1;
            font-size: 0.8rem;
            font-weight: 700;
            display: block;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        .card-destaque h2 {
            font-size: 1.5rem;
            margin: 0 0 8px 0;
            color: #ffffff;
        }
        .card-destaque p {
            color: #e2e8f0;
            font-size: 0.95rem;
            margin: 0;
        }

        .filter-container {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding-bottom: 8px;
            margin-bottom: 24px;
        }
        .filter-btn {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #475569;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }
        .filter-btn.active {
            background: var(--azul);
            color: #ffffff;
            border-color: var(--azul);
        }

        .dicas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
        }
        .card-dica-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .card-dica {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            box-sizing: border-box;
            transition: transform 0.2s, box-shadow 0.2s;
            border-top-width: 4px;
        }
        .card-dica:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.08);
        }
        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }
        .card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .badge-categoria {
            font-size: 0.75rem;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 12px;
            text-transform: uppercase;
        }
        .card-dica h3 {
            font-size: 1.1rem;
            color: #0f172a;
            margin: 0 0 6px 0;
        }
        .card-dica p {
            color: #64748b;
            font-size: 0.88rem;
            line-height: 1.4;
            margin: 0 0 16px 0;
        }
        .card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f1f5f9;
            padding-top: 12px;
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <main>
            <div style="margin-bottom: 20px;">
                <span style="color: var(--laranja); font-weight: bold; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em;">Aprenda Todo Dia</span>
                <h2 style="font-size: 1.8rem; color: #0f172a; margin: 4px 0 6px 0;">💡 Dicas Financeiras</h2>
                <p style="color: #64748b; margin: 0;">Pílulas de conhecimento práticas para transformar sua relação com o dinheiro.</p>
            </div>

            <!-- Card Destaque Clicável -->
            <a href="ver_dica.php?id=<?php echo $destaque['id']; ?>" class="card-destaque">
                <span class="tag-destaque">⭐ Dica Principal da Semana</span>
                <h2><?php echo htmlspecialchars($destaque['titulo']); ?></h2>
                <p><?php echo htmlspecialchars($destaque['subtitulo']); ?> →</p>
            </a>

            <!-- Filtros de Categorias -->
            <div class="filter-container">
                <button class="filter-btn active" onclick="filtrarDicas('todos', this)">Todos</button>
                <button class="filter-btn" onclick="filtrarDicas('Poupança', this)">Poupança</button>
                <button class="filter-btn" onclick="filtrarDicas('Consumo', this)">Consumo Consciente</button>
                <button class="filter-btn" onclick="filtrarDicas('Planejamento', this)">Planejamento</button>
                <button class="filter-btn" onclick="filtrarDicas('Hábitos', this)">Hábitos</button>
                <button class="filter-btn" onclick="filtrarDicas('Investimentos', this)">Investimentos</button>
            </div>

            <div id="mensagem-vazia" style="display: none; padding: 40px; text-align: center; color: #94a3b8;">
                Nenhuma dica encontrada nessa categoria.
            </div>

            <!-- Grid de Dicas -->
            <div class="dicas-grid">
                <?php foreach ($dicas as $d): ?>
                    <a href="ver_dica.php?id=<?php echo $d['id']; ?>" class="card-dica-link" data-categoria="<?php echo htmlspecialchars($d['categoria']); ?>">
                        <div class="card-dica" style="border-top-color: <?php echo $d['borda_cor']; ?>;">
                            <div>
                                <div class="card-top">
                                    <div class="card-icon"><?php echo $d['icone']; ?></div>
                                    <span class="badge-categoria" style="background-color: <?php echo $d['badge_cor']; ?>; color: <?php echo $d['badge_texto']; ?>;">
                                        <?php echo htmlspecialchars($d['categoria']); ?>
                                    </span>
                                </div>
                                <h3><?php echo htmlspecialchars($d['titulo']); ?></h3>
                                <p><?php echo htmlspecialchars($d['subtitulo']); ?></p>
                            </div>
                            <div class="card-bottom">
                                <span>📖 Leitura rápida</span>
                                <span><?php echo $d['tempo']; ?></span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <script>
    function filtrarDicas(categoria, elemento) {
        const botoes = document.querySelectorAll('.filter-btn');
        botoes.forEach(btn => btn.classList.remove('active'));
        elemento.classList.add('active');

        const cards = document.querySelectorAll('.card-dica-link');
        let encontrou = false;

        cards.forEach(card => {
            const catCard = card.getAttribute('data-categoria');
            if (categoria === 'todos' || catCard === categoria) {
                card.style.display = 'block';
                encontrou = true;
            } else {
                card.style.display = 'none';
            }
        });

        const msgVazia = document.getElementById('mensagem-vazia');
        if (msgVazia) {
            msgVazia.style.display = encontrou ? 'none' : 'block';
        }
    }
    </script>
</body>
</html>
