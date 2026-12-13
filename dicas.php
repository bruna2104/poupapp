<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$destaque = [
    'id' => 9,
    'titulo' => 'Primeiro Salário & Conta Digital sem Taxas',
    'subtitulo' => 'Como escolher sua primeira conta sem anuidade, entender salário líquido vs. bruto e evitar armadilhas de crédito.',
    'categoria' => 'Vida Adulta',
    'icone' => '💼',
    'tempo' => '3 min'
];

$dicas = [
    [
        'id' => 1,
        'titulo' => 'Monte seu Fundo de Emergência',
        'subtitulo' => 'A rede de segurança que todo mundo precisa ter antes de qualquer objetivo de consumo.',
        'categoria' => 'Poupança',
        'icone' => '🛡️',
        'tempo' => '3 min'
    ],
    [
        'id' => 2,
        'titulo' => 'Querer vs. Precisar',
        'subtitulo' => 'A pergunta decisiva que você deve fazer antes de passar o cartão ou concluir uma compra.',
        'categoria' => 'Consumo',
        'icone' => '🛒',
        'tempo' => '2 min'
    ],
    [
        'id' => 3,
        'titulo' => 'Orçamento em 3 Passos',
        'subtitulo' => 'Organize suas entradas e saídas para descobrir exatamente para onde seu dinheiro vai.',
        'categoria' => 'Planejamento',
        'icone' => '📋',
        'tempo' => '4 min'
    ],
    [
        'id' => 4,
        'titulo' => 'Pesquise Antes de Comprar',
        'subtitulo' => 'Comparar preços e aproveitar descontos no Pix é uma habilidade que protege seu bolso.',
        'categoria' => 'Consumo',
        'icone' => '🔍',
        'tempo' => '2 min'
    ],
    [
        'id' => 5,
        'titulo' => 'O Poder dos Pequenos Hábitos',
        'subtitulo' => 'Como pequenas escolhas diárias geram resultados financeiros expressivos ao longo do ano.',
        'categoria' => 'Hábitos',
        'icone' => '⚡',
        'tempo' => '3 min'
    ],
    [
        'id' => 6,
        'titulo' => 'Metas SMART para Poupança',
        'subtitulo' => 'Transforme intenções vagas em objetivos específicos, mensuráveis e com prazo definido.',
        'categoria' => 'Planejamento',
        'icone' => '🎯',
        'tempo' => '3 min'
    ],
    [
        'id' => 7,
        'titulo' => 'Uso Inteligente do Cartão',
        'subtitulo' => 'Transforme o cartão de crédito em aliado e evite a armadilha do juro rotativo.',
        'categoria' => 'Consumo',
        'icone' => '💳',
        'tempo' => '3 min'
    ],
    [
        'id' => 8,
        'titulo' => 'Primeiros Passos nos Investimentos',
        'subtitulo' => 'Entenda como a renda fixa segura faz o seu dinheiro trabalhar para você.',
        'categoria' => 'Investimentos',
        'icone' => '📈',
        'tempo' => '4 min'
    ]
];

$dicas_lidas = $_SESSION['dicas_lidas'] ?? [];
$todos_ids = array_merge([$destaque['id']], array_column($dicas, 'id'));
$total_guias = count($todos_ids);
$guias_lidos = 0;
foreach ($todos_ids as $gid) {
    if (!empty($dicas_lidas[$gid])) {
        $guias_lidos++;
    }
}
$progresso_leitura = $total_guias > 0 ? round(($guias_lidos / $total_guias) * 100) : 0;
$destaque_lido = !empty($dicas_lidas[$destaque['id']]);

$categorias = ['Todos', 'Poupança', 'Consumo', 'Planejamento', 'Hábitos', 'Investimentos', 'Vida Adulta'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dicas Financeiras - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Painel Superior Editorial (RF-01) */
        .editorial-panel {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 28px 32px;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
        }

        .editorial-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .editorial-eyebrow {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            color: #94a3b8;
            margin-bottom: 6px;
        }

        .editorial-title {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .editorial-subtitle {
            font-size: 0.92rem;
            color: #cbd5e1;
            margin: 0;
        }

        .editorial-progress-stat {
            text-align: right;
            flex-shrink: 0;
        }

        .editorial-progress-label {
            display: block;
            font-size: 0.74rem;
            color: #94a3b8;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .editorial-progress-value {
            font-size: 1.05rem;
            font-weight: 700;
            color: #ffffff;
        }

        .editorial-progress-track {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            overflow: hidden;
        }

        .editorial-progress-fill {
            height: 100%;
            background: #22c55e;
            border-radius: 999px;
            transition: width 0.35s ease;
        }

        /* Destaque Integrado do Guia #9 */
        .featured-guide {
            display: block;
            margin-top: 22px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            padding: 20px 22px;
            text-decoration: none;
            color: #ffffff;
            transition: background 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
        }

        .featured-guide:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.24);
            transform: translateY(-2px);
        }

        .featured-guide-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .featured-badge {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #cbd5e1;
        }

        .featured-category-time {
            font-size: 0.8rem;
            font-weight: 600;
            color: #94a3b8;
        }

        .featured-guide-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 6px 0;
            letter-spacing: -0.01em;
        }

        .featured-guide-desc {
            font-size: 0.9rem;
            color: #cbd5e1;
            line-height: 1.5;
            margin: 0 0 14px 0;
        }

        .featured-guide-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.82rem;
        }

        .featured-status-pending {
            color: #94a3b8;
            font-weight: 500;
        }

        .featured-status-done {
            color: #34d399;
            font-weight: 600;
        }

        .featured-action {
            color: #ffffff;
            font-weight: 700;
        }

        /* Barra de Busca + Pill Switcher (RF-02) */
        .dicas-toolbar {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 22px;
        }

        .search-wrapper {
            position: relative;
            width: 100%;
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.95rem;
            color: #94a3b8;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px 12px 40px;
            font-size: 0.92rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .search-input::placeholder {
            color: #94a3b8;
        }

        .search-input:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
        }

        .pill-scroll {
            overflow-x: auto;
            padding-bottom: 2px;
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
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .pill-btn:hover {
            color: #0f172a;
        }

        .pill-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
        }

        /* Grid Uniforme de 2 Colunas (RF-03) */
        .dicas-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .card-dica {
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

        .card-dica:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
        }

        .card-dica-top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .card-dica-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .card-dica-meta {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
            letter-spacing: 0.01em;
        }

        .card-dica-body h3 {
            font-size: 1.12rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 6px 0;
            letter-spacing: -0.01em;
            line-height: 1.35;
        }

        .card-dica-body p {
            font-size: 0.88rem;
            color: #64748b;
            line-height: 1.5;
            margin: 0;
        }

        .card-dica-footer {
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 0.82rem;
        }

        .status-xp {
            color: #64748b;
            font-weight: 500;
        }

        .status-done {
            color: #059669;
            font-weight: 600;
        }

        .action-read {
            color: #0f172a;
            font-weight: 700;
        }

        .action-reread {
            color: #64748b;
            font-weight: 600;
        }

        .card-dica:hover .action-reread {
            color: #0f172a;
        }

        /* Estado Vazio */
        .empty-state {
            display: none;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 16px;
            padding: 44px 24px;
            text-align: center;
            color: #64748b;
        }

        .empty-state-icon {
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .empty-state h4 {
            color: #0f172a;
            font-size: 1rem;
            font-weight: 700;
            margin: 0 0 4px 0;
        }

        .empty-state p {
            font-size: 0.88rem;
            margin: 0 0 14px 0;
        }

        .btn-reset-filtros {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .btn-reset-filtros:hover {
            background: #f1f5f9;
        }

        @media (max-width: 768px) {
            .editorial-panel {
                padding: 22px 20px;
            }
            .editorial-progress-stat {
                text-align: left;
            }
            .dicas-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <main>
            <!-- Painel Superior Editorial + Leitura em Destaque (RF-01) -->
            <section class="editorial-panel">
                <div class="editorial-top">
                    <div>
                        <div class="editorial-eyebrow">Microlearning Financeiro</div>
                        <h2 class="editorial-title">Guias de Educação Financeira</h2>
                        <p class="editorial-subtitle">Leituras rápidas e práticas para decisões conscientes no dia a dia.</p>
                    </div>
                    <div class="editorial-progress-stat">
                        <span class="editorial-progress-label">Progresso de leitura</span>
                        <span class="editorial-progress-value"><?php echo $guias_lidos; ?> de <?php echo $total_guias; ?> guias lidos</span>
                    </div>
                </div>

                <div class="editorial-progress-track" role="progressbar" aria-valuenow="<?php echo $progresso_leitura; ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="editorial-progress-fill" style="width: <?php echo $progresso_leitura; ?>%;"></div>
                </div>

                <!-- Guia #9 integrado ao painel superior (sem duplicar no grid abaixo) -->
                <a href="ver_dica.php?id=<?php echo $destaque['id']; ?>"
                   class="featured-guide guia-filtravel"
                   data-categoria="<?php echo htmlspecialchars($destaque['categoria']); ?>"
                   data-titulo="<?php echo htmlspecialchars($destaque['titulo']); ?>"
                   data-resumo="<?php echo htmlspecialchars($destaque['subtitulo']); ?>">
                    <div class="featured-guide-meta">
                        <span class="featured-badge">Leitura em Destaque</span>
                        <span class="featured-category-time"><?php echo $destaque['icone']; ?> <?php echo htmlspecialchars($destaque['categoria']); ?> • <?php echo htmlspecialchars($destaque['tempo']); ?></span>
                    </div>
                    <h3 class="featured-guide-title"><?php echo htmlspecialchars($destaque['titulo']); ?></h3>
                    <p class="featured-guide-desc"><?php echo htmlspecialchars($destaque['subtitulo']); ?></p>
                    <div class="featured-guide-footer">
                        <?php if ($destaque_lido): ?>
                            <span class="featured-status-done">✓ Concluído</span>
                            <span class="featured-action">Rever guia →</span>
                        <?php else: ?>
                            <span class="featured-status-pending">+10 XP ao concluir</span>
                            <span class="featured-action">Ler guia →</span>
                        <?php endif; ?>
                    </div>
                </a>
            </section>

            <!-- Busca Instantânea + Filtros em Pill Switcher (RF-02) -->
            <section class="dicas-toolbar">
                <div class="search-wrapper">
                    <span class="search-icon" aria-hidden="true">🔍</span>
                    <input type="search"
                           id="busca-dicas"
                           class="search-input"
                           placeholder="Buscar por cartão, Pix, orçamento..."
                           aria-label="Buscar guias financeiros"
                           oninput="aplicarFiltros()">
                </div>

                <div class="pill-scroll">
                    <div class="pill-switcher" role="tablist" aria-label="Filtrar guias por categoria">
                        <?php foreach ($categorias as $idx => $cat): ?>
                            <button type="button"
                                    class="pill-btn <?php echo $idx === 0 ? 'active' : ''; ?>"
                                    data-filtro="<?php echo htmlspecialchars($cat); ?>"
                                    onclick="selecionarCategoria(this)">
                                <?php echo htmlspecialchars($cat); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <!-- Estado Vazio (RF-02) -->
            <div id="mensagem-vazia" class="empty-state">
                <div class="empty-state-icon">📖</div>
                <h4>Nenhum guia encontrado</h4>
                <p>Tente outro termo na busca ou volte para todas as categorias.</p>
                <button type="button" class="btn-reset-filtros" onclick="limparFiltros()">Mostrar todos os guias</button>
            </div>

            <!-- Grid Uniforme de 8 Guias (RF-03) -->
            <section class="dicas-grid" id="grid-dicas">
                <?php foreach ($dicas as $d):
                    $lida = !empty($dicas_lidas[$d['id']]);
                ?>
                    <a href="ver_dica.php?id=<?php echo $d['id']; ?>"
                       class="card-dica guia-filtravel"
                       data-categoria="<?php echo htmlspecialchars($d['categoria']); ?>"
                       data-titulo="<?php echo htmlspecialchars($d['titulo']); ?>"
                       data-resumo="<?php echo htmlspecialchars($d['subtitulo']); ?>">
                        <div>
                            <div class="card-dica-top">
                                <div class="card-dica-icon"><?php echo $d['icone']; ?></div>
                                <span class="card-dica-meta">
                                    <?php echo htmlspecialchars($d['categoria']); ?> • <?php echo htmlspecialchars($d['tempo']); ?>
                                </span>
                            </div>
                            <div class="card-dica-body">
                                <h3><?php echo htmlspecialchars($d['titulo']); ?></h3>
                                <p><?php echo htmlspecialchars($d['subtitulo']); ?></p>
                            </div>
                        </div>

                        <div class="card-dica-footer">
                            <?php if ($lida): ?>
                                <span class="status-done">✓ Concluído</span>
                                <span class="action-reread">Rever guia →</span>
                            <?php else: ?>
                                <span class="status-xp">+10 XP ao concluir</span>
                                <span class="action-read">Ler guia →</span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </section>
        </main>
    </div>

    <script>
    let categoriaAtiva = 'Todos';

    function normalizarTexto(texto) {
        return (texto || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function selecionarCategoria(botao) {
        document.querySelectorAll('.pill-btn').forEach(btn => btn.classList.remove('active'));
        botao.classList.add('active');
        categoriaAtiva = botao.getAttribute('data-filtro') || 'Todos';
        aplicarFiltros();
    }

    function aplicarFiltros() {
        const inputBusca = document.getElementById('busca-dicas');
        const termo = normalizarTexto(inputBusca ? inputBusca.value.trim() : '');

        const itens = document.querySelectorAll('.guia-filtravel');
        let visiveis = 0;
        let visiveisGrid = 0;

        itens.forEach(item => {
            const cat = item.getAttribute('data-categoria') || '';
            const titulo = normalizarTexto(item.getAttribute('data-titulo'));
            const resumo = normalizarTexto(item.getAttribute('data-resumo'));
            const catNorm = normalizarTexto(cat);

            const bateCategoria = (categoriaAtiva === 'Todos' || cat === categoriaAtiva);
            const bateBusca = (!termo || titulo.includes(termo) || resumo.includes(termo) || catNorm.includes(termo));

            if (bateCategoria && bateBusca) {
                item.style.display = item.classList.contains('card-dica') ? 'flex' : 'block';
                visiveis++;
                if (item.classList.contains('card-dica')) {
                    visiveisGrid++;
                }
            } else {
                item.style.display = 'none';
            }
        });

        const grid = document.getElementById('grid-dicas');
        if (grid) {
            grid.style.display = visiveisGrid > 0 ? 'grid' : 'none';
        }

        const msgVazia = document.getElementById('mensagem-vazia');
        if (msgVazia) {
            msgVazia.style.display = visiveis === 0 ? 'block' : 'none';
        }
    }

    function limparFiltros() {
        const inputBusca = document.getElementById('busca-dicas');
        if (inputBusca) {
            inputBusca.value = '';
        }
        const btnTodos = document.querySelector('.pill-btn[data-filtro="Todos"]');
        if (btnTodos) {
            selecionarCategoria(btnTodos);
        } else {
            categoriaAtiva = 'Todos';
            aplicarFiltros();
        }
    }
    </script>
</body>
</html>
