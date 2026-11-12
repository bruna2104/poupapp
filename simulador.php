<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();

// Valores iniciais para renderização do servidor (compatibilidade e SEO)
$valor_diario = isset($_GET['valor_diario']) ? floatval($_GET['valor_diario']) : 5.00;
if ($valor_diario <= 0) $valor_diario = 5.00;

$dias_mes = 30;
$valor_mensal_equivalente = $valor_diario * $dias_mes;
$taxa_mensal = 0.008; // 0.8% ao mês (CDB / CDI ~ 10% a.a.)

// Utiliza a função global declarada em conexao.php
$total_guardado_6m = $valor_mensal_equivalente * 6;
$total_com_juros_6m = simular_investimento($valor_mensal_equivalente, 6, $taxa_mensal);

$total_guardado_1a = $valor_mensal_equivalente * 12;
$total_com_juros_1a = simular_investimento($valor_mensal_equivalente, 12, $taxa_mensal);

$total_guardado_3a = $valor_mensal_equivalente * 36;
$total_com_juros_3a = simular_investimento($valor_mensal_equivalente, 36, $taxa_mensal);

// Calculadora Regra 50-30-20
$renda_mensal = isset($_GET['renda_mensal']) ? floatval($_GET['renda_mensal']) : 200.00;
if ($renda_mensal <= 0) $renda_mensal = 200.00;

$divisao_regra = calcular_regra_50_30_20($renda_mensal);
$necessidades = $divisao_regra['necessidades'];
$desejos = $divisao_regra['desejos'];
$futuro = $divisao_regra['futuro'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador do Futuro - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ========================================================
           DESIGN SYSTEM MINIMALISTA: FINTECH MODERNA & PILL SWITCHER
           ======================================================== */
        .simulador-page-header {
            margin-bottom: 24px;
        }

        .simulador-page-header h2 {
            font-size: 1.75rem;
            color: #0f172a;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }

        .simulador-page-header p {
            color: #64748b;
            font-size: 0.96rem;
            line-height: 1.5;
            margin: 0;
        }

        /* RF-01: Seletor de Abas Estilo Segmented Control */
        .segmented-control-wrapper {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 24px;
        }

        .segmented-control {
            display: inline-flex;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 9999px;
            padding: 4px;
            gap: 4px;
            width: 100%;
            max-width: 520px;
        }

        .segmented-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 0.92rem;
            font-weight: 600;
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            white-space: nowrap;
        }

        .segmented-btn:hover:not(.active) {
            color: #0f172a;
            background-color: rgba(255, 255, 255, 0.6);
        }

        .segmented-btn.active {
            background-color: #0f172a;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
        }

        /* Container de conteúdo das abas */
        .simulador-tab-panel {
            display: none;
        }

        .simulador-tab-panel.active {
            display: block;
            animation: fadeInTab 0.25s ease-out;
        }

        @keyframes fadeInTab {
            from {
                opacity: 0;
                transform: translateY(4px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Cartão principal do simulador */
        .simulador-card-modern {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            margin-bottom: 24px;
        }

        .simulador-card-header {
            margin-bottom: 22px;
        }

        .simulador-card-header h3 {
            color: #0f172a;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            margin-bottom: 6px;
        }

        .simulador-card-header p {
            color: #64748b;
            font-size: 0.92rem;
            line-height: 1.5;
            margin: 0;
        }

        /* Grupo de Input e Botões Rápidos */
        .interactive-input-section {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 24px;
        }

        .input-row {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .input-currency-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            width: 100%;
            max-width: 280px;
        }

        .input-currency-symbol {
            position: absolute;
            left: 14px;
            font-weight: 700;
            color: #64748b;
            font-size: 1.05rem;
            pointer-events: none;
        }

        .input-currency-field {
            width: 100%;
            padding: 12px 14px 12px 42px;
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            outline: none;
            transition: all 0.15s ease;
        }

        .input-currency-field:focus {
            background: #ffffff;
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1);
        }

        .interactive-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        /* Botões Rápidos em Pills */
        .quick-pills-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .quick-pills-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-right: 2px;
        }

        .quick-pill-btn {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .quick-pill-btn:hover {
            border-color: #cbd5e1;
            background: #ffffff;
            color: #0f172a;
        }

        .quick-pill-btn.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        /* Banner de Equivalência Mensal */
        .callout-pill-clean {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 12px 18px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.92rem;
            color: #166534;
        }

        .callout-pill-clean strong {
            color: #14532d;
            font-weight: 700;
        }

        /* RF-02: Grid de Projeção em 3 Colunas Limpas */
        .projection-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .projection-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .projection-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.04);
        }

        .projection-card.destaque {
            background: #ffffff;
            border: 1.5px solid #86efac;
            position: relative;
        }

        .projection-badge {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .projection-card.destaque .projection-badge {
            color: #15803d;
        }

        .projection-value {
            font-size: 1.6rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
            margin-bottom: 12px;
            line-height: 1.1;
        }

        .projection-breakdown {
            font-size: 0.8rem;
            color: #64748b;
            border-top: 1px dashed #e2e8f0;
            padding-top: 10px;
            line-height: 1.5;
        }

        .projection-breakdown-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }

        .lucro-tag {
            color: #16a34a;
            font-weight: 700;
        }

        /* Bloco de Ação Enxuto */
        .action-banner-clean {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .action-banner-text {
            flex: 1;
            min-width: 260px;
        }

        .action-banner-text h4 {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .action-banner-text p {
            font-size: 0.88rem;
            color: #64748b;
            margin: 0;
            line-height: 1.45;
        }

        .btn-action-direct {
            background: #0f172a;
            color: #ffffff;
            font-size: 0.92rem;
            font-weight: 700;
            padding: 12px 22px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn-action-direct:hover {
            background: #1e293b;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }

        /* RF-03: Barra Proporcional Segmentada (50-30-20) */
        .bar-container-503020 {
            margin: 24px 0 28px 0;
        }

        .bar-legend-top {
            display: flex;
            justify-content: space-between;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #475569;
        }

        .progress-bar-proportional {
            display: flex;
            width: 100%;
            height: 22px;
            border-radius: 9999px;
            overflow: hidden;
            background-color: #e2e8f0;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .bar-segment {
            height: 100%;
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        .bar-seg-necessidades {
            background-color: #1e293b; /* Azul Ardósia */
            width: 50%;
        }

        .bar-seg-desejos {
            background-color: #f59e0b; /* Âmbar */
            width: 30%;
        }

        .bar-seg-futuro {
            background-color: #22c55e; /* Verde Esmeralda */
            width: 20%;
        }

        /* 3 Colunas Limpas da Regra 50-30-20 */
        .columns-regra-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .col-regra-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .col-regra-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .col-regra-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .col-regra-title {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .col-regra-val {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 10px;
            letter-spacing: -0.01em;
        }

        .col-regra-desc {
            font-size: 0.82rem;
            color: #64748b;
            line-height: 1.45;
            margin: 0;
        }

        /* Dica de Ouro em 1 Linha */
        .dica-ouro-banner {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: #334155;
            margin-bottom: 24px;
        }

        .dica-ouro-banner strong {
            color: #0f172a;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .projection-grid,
            .columns-regra-grid {
                grid-template-columns: 1fr;
            }

            .segmented-control {
                max-width: 100%;
            }

            .segmented-btn {
                padding: 8px 12px;
                font-size: 0.85rem;
            }

            .simulador-card-modern {
                padding: 20px;
            }

            .action-banner-clean {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-action-direct {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <div class="simulador-page-header">
            <h2>🚀 Simulador do Futuro</h2>
            <p>Descubra o impacto de pequenas economias diárias e organize seu orçamento com métodos comprovados.</p>
        </div>

        <!-- RF-01: Seletor de Abas Estilo Segmented Control -->
        <div class="segmented-control-wrapper">
            <div class="segmented-control" role="tablist">
                <button type="button" class="segmented-btn active" id="btn-tab-lanche" onclick="trocarAbaSimulador('tab-lanche', this)" role="tab" aria-selected="true">
                    <span>⚡ O Efeito do Lanche</span>
                </button>
                <button type="button" class="segmented-btn" id="btn-tab-regra" onclick="trocarAbaSimulador('tab-regra', this)" role="tab" aria-selected="false">
                    <span>⚖️ Regra 50-30-20 da Mesada</span>
                </button>
            </div>
        </div>

        <!-- ==========================================
             ABA 1: O EFEITO DO LANCHE (RF-02)
             ========================================== -->
        <div id="tab-lanche" class="simulador-tab-panel active" role="tabpanel">
            <div class="simulador-card-modern">
                <div class="simulador-card-header">
                    <h3>Quanto você pode poupar por dia?</h3>
                    <p>Aquele lanche, refrigerante ou doce parece pouco no dia a dia. Veja o que acontece quando esse valor rende a juros compostos (0.8% a.m.).</p>
                </div>

                <!-- Entrada Interativa JS (Sem reload) -->
                <div class="interactive-input-section">
                    <div>
                        <label for="valor_diario" class="interactive-label">Valor economizado por dia:</label>
                        <div class="input-row">
                            <div class="input-currency-wrapper">
                                <span class="input-currency-symbol">R$</span>
                                <input type="number" step="0.50" min="1" max="100" id="valor_diario" class="input-currency-field" value="<?php echo number_format($valor_diario, 2, '.', ''); ?>" oninput="recalcularLanche()">
                            </div>
                        </div>
                    </div>

                    <!-- Pills de Atalhos Rápidos -->
                    <div class="quick-pills-row">
                        <span class="quick-pills-label">Sugestões:</span>
                        <button type="button" class="quick-pill-btn <?php echo ($valor_diario == 2) ? 'active' : ''; ?>" onclick="definirValorDiario(2)">🍬 R$ 2 (Doce)</button>
                        <button type="button" class="quick-pill-btn <?php echo ($valor_diario == 5) ? 'active' : ''; ?>" onclick="definirValorDiario(5)">🥤 R$ 5 (Refrigerante)</button>
                        <button type="button" class="quick-pill-btn <?php echo ($valor_diario == 10) ? 'active' : ''; ?>" onclick="definirValorDiario(10)">🍔 R$ 10 (Salgado + Suco)</button>
                        <button type="button" class="quick-pill-btn <?php echo ($valor_diario == 15) ? 'active' : ''; ?>" onclick="definirValorDiario(15)">🍕 R$ 15 (Combo Lanche)</button>
                    </div>
                </div>

                <!-- Callout de Equivalência Mensal -->
                <div class="callout-pill-clean">
                    <span>💡</span>
                    <span>
                        Economizando <strong id="res-diario-txt">R$ <?php echo number_format($valor_diario, 2, ',', '.'); ?>/dia</strong>, são <strong id="res-mensal-txt">R$ <?php echo number_format($valor_mensal_equivalente, 2, ',', '.'); ?>/mês</strong> investidos no seu futuro!
                    </span>
                </div>

                <!-- 3 Colunas Limpas de Projeção -->
                <div class="projection-grid">
                    <!-- 6 Meses -->
                    <div class="projection-card">
                        <div>
                            <div class="projection-badge">📅 Em 6 Meses</div>
                            <div class="projection-value" id="val-proj-6m">R$ <?php echo number_format($total_com_juros_6m, 2, ',', '.'); ?></div>
                        </div>
                        <div class="projection-breakdown">
                            <div class="projection-breakdown-row">
                                <span>Guardado bruto:</span>
                                <span id="val-guardado-6m">R$ <?php echo number_format($total_guardado_6m, 2, ',', '.'); ?></span>
                            </div>
                            <div class="projection-breakdown-row">
                                <span>Rendimento de juros:</span>
                                <span class="lucro-tag" id="val-lucro-6m">+ R$ <?php echo number_format($total_com_juros_6m - $total_guardado_6m, 2, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- 1 Ano -->
                    <div class="projection-card">
                        <div>
                            <div class="projection-badge">🎓 Em 1 Ano</div>
                            <div class="projection-value" id="val-proj-1a">R$ <?php echo number_format($total_com_juros_1a, 2, ',', '.'); ?></div>
                        </div>
                        <div class="projection-breakdown">
                            <div class="projection-breakdown-row">
                                <span>Guardado bruto:</span>
                                <span id="val-guardado-1a">R$ <?php echo number_format($total_guardado_1a, 2, ',', '.'); ?></span>
                            </div>
                            <div class="projection-breakdown-row">
                                <span>Rendimento de juros:</span>
                                <span class="lucro-tag" id="val-lucro-1a">+ R$ <?php echo number_format($total_com_juros_1a - $total_guardado_1a, 2, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- 3 Anos (Destaque) -->
                    <div class="projection-card destaque">
                        <div>
                            <div class="projection-badge">🏆 Fim do Ensino Médio (3 Anos)</div>
                            <div class="projection-value" id="val-proj-3a">R$ <?php echo number_format($total_com_juros_3a, 2, ',', '.'); ?></div>
                        </div>
                        <div class="projection-breakdown">
                            <div class="projection-breakdown-row">
                                <span>Guardado bruto:</span>
                                <span id="val-guardado-3a">R$ <?php echo number_format($total_guardado_3a, 2, ',', '.'); ?></span>
                            </div>
                            <div class="projection-breakdown-row">
                                <span>Lucro dos Juros:</span>
                                <span class="lucro-tag" id="val-lucro-3a">+ R$ <?php echo number_format($total_com_juros_3a - $total_guardado_3a, 2, ',', '.'); ?> 🔥</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bloco de Ação Enxuto Conectado a Metas -->
                <div class="action-banner-clean">
                    <div class="action-banner-text">
                        <h4>O que dá para realizar com esse valor em 3 anos?</h4>
                        <p>Com esse montante acumulado, você pode pagar sua CNH, adquirir um notebook para os estudos ou bancar sua viagem de formatura sem dívidas!</p>
                    </div>
                    <a href="metas.php" class="btn-action-direct">
                        <span>🎯 Criar meta com esse valor →</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- ==========================================
             ABA 2: REGRA 50-30-20 DA MESADA (RF-03)
             ========================================== -->
        <div id="tab-regra" class="simulador-tab-panel" role="tabpanel">
            <div class="simulador-card-modern">
                <div class="simulador-card-header">
                    <h3>A Regra 50-30-20 adaptada para Estudantes</h3>
                    <p>O segredo para a tranquilidade financeira é manter uma proporção saudável entre necessidades, lazer e o seu futuro.</p>
                </div>

                <!-- Entrada de Renda Mensal (Sem reload) -->
                <div class="interactive-input-section">
                    <div>
                        <label for="renda_mensal" class="interactive-label">Quanto você recebe por mês? (Mesada, bolsa, estágio, projetos):</label>
                        <div class="input-row">
                            <div class="input-currency-wrapper">
                                <span class="input-currency-symbol">R$</span>
                                <input type="number" step="10" min="20" max="10000" id="renda_mensal" class="input-currency-field" value="<?php echo number_format($renda_mensal, 2, '.', ''); ?>" oninput="recalcularRegra()">
                            </div>
                        </div>
                    </div>

                    <!-- Pills Rápidas de Exemplos Comuns -->
                    <div class="quick-pills-row">
                        <span class="quick-pills-label">Exemplos:</span>
                        <button type="button" class="quick-pill-btn <?php echo ($renda_mensal == 100) ? 'active' : ''; ?>" onclick="definirRendaMensal(100)">R$ 100 (Mesada básica)</button>
                        <button type="button" class="quick-pill-btn <?php echo ($renda_mensal == 250) ? 'active' : ''; ?>" onclick="definirRendaMensal(250)">R$ 250 (Mesada + Freelances)</button>
                        <button type="button" class="quick-pill-btn <?php echo ($renda_mensal == 700) ? 'active' : ''; ?>" onclick="definirRendaMensal(700)">R$ 700 (Jovem Aprendiz / Estágio)</button>
                    </div>
                </div>

                <!-- Barra Visual Proporcional Horizontal Segmentada -->
                <div class="bar-container-503020">
                    <div class="bar-legend-top">
                        <span style="color: #1e293b;">50% Necessidades</span>
                        <span style="color: #d97706;">30% Desejos</span>
                        <span style="color: #15803d;">20% Poupança</span>
                    </div>
                    <div class="progress-bar-proportional" title="Proporção 50-30-20">
                        <div class="bar-segment bar-seg-necessidades">50%</div>
                        <div class="bar-segment bar-seg-desejos">30%</div>
                        <div class="bar-segment bar-seg-futuro">20%</div>
                    </div>
                </div>

                <!-- 3 Colunas Limpas da Regra 50-30-20 -->
                <div class="columns-regra-grid">
                    <!-- Necessidades -->
                    <div class="col-regra-item">
                        <div>
                            <div class="col-regra-header">
                                <span class="col-regra-dot" style="background-color: #1e293b;"></span>
                                <span class="col-regra-title" style="color: #1e293b;">50% • Necessidades</span>
                            </div>
                            <div class="col-regra-val" id="val-regra-nec">R$ <?php echo number_format($necessidades, 2, ',', '.'); ?></div>
                        </div>
                        <p class="col-regra-desc">Passagem de ônibus, material escolar, recarga de celular e lanche obrigatório do dia a dia.</p>
                    </div>

                    <!-- Desejos -->
                    <div class="col-regra-item">
                        <div>
                            <div class="col-regra-header">
                                <span class="col-regra-dot" style="background-color: #f59e0b;"></span>
                                <span class="col-regra-title" style="color: #d97706;">30% • Desejos e Lazer</span>
                            </div>
                            <div class="col-regra-val" id="val-regra-des">R$ <?php echo number_format($desejos, 2, ',', '.'); ?></div>
                        </div>
                        <p class="col-regra-desc">Cinema com amigos, assinaturas (Spotify/Netflix), açaí, skins de jogos e diversão no fim de semana.</p>
                    </div>

                    <!-- Futuro -->
                    <div class="col-regra-item" style="border-color: #bbf7d0; background: #f0fdf4;">
                        <div>
                            <div class="col-regra-header">
                                <span class="col-regra-dot" style="background-color: #22c55e;"></span>
                                <span class="col-regra-title" style="color: #15803d;">20% • Seu Futuro</span>
                            </div>
                            <div class="col-regra-val" style="color: #15803d;" id="val-regra-fut">R$ <?php echo number_format($futuro, 2, ',', '.'); ?></div>
                        </div>
                        <p class="col-regra-desc">Dinheiro intocável! Vai direto para suas metas ou reserva de oportunidade no PoupApp.</p>
                    </div>
                </div>

                <!-- Dica de Ouro em 1 Linha -->
                <div class="dica-ouro-banner">
                    <span>💡</span>
                    <span>
                        <strong>Dica de Ouro:</strong> Pague-se primeiro! Ao receber sua renda ou mesada, separe imediatamente os <strong id="dica-futuro-val">R$ <?php echo number_format($futuro, 2, ',', '.'); ?></strong> antes de começar a gastar o resto.
                    </span>
                </div>

                <!-- Bloco de Ação Enxuto Conectado a Metas -->
                <div class="action-banner-clean">
                    <div class="action-banner-text">
                        <h4>Pronto para direcionar seus 20%?</h4>
                        <p>Crie uma caixinha ou meta específica no PoupApp para proteger essa quantia e acompanhar seu progresso.</p>
                    </div>
                    <a href="metas.php" class="btn-action-direct">
                        <span>🎯 Criar meta para os seus 20% →</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- Scripts com Recálculo Dinâmico 100% Client-Side -->
    <script>
    // Formata números em padrão monetário brasileiro R$ 0,00
    function formatarMoeda(val) {
        return 'R$ ' + val.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // Função de Juros Compostos com aportes mensais idêntica ao PHP em conexao.php
    function calcularInvestimento(aporteMensal, meses, taxa = 0.008) {
        let acumulado = 0;
        for (let i = 1; i <= meses; i++) {
            acumulado = (acumulado + aporteMensal) * (1 + taxa);
        }
        return acumulado;
    }

    // RF-01: Troca de Abas Fluida via Segmented Control
    function trocarAbaSimulador(tabId, botao) {
        document.querySelectorAll('.simulador-tab-panel').forEach(function(panel) {
            panel.classList.remove('active');
            panel.setAttribute('aria-hidden', 'true');
        });
        document.querySelectorAll('.segmented-btn').forEach(function(btn) {
            btn.classList.remove('active');
            btn.setAttribute('aria-selected', 'false');
        });

        const targetPanel = document.getElementById(tabId);
        if (targetPanel) {
            targetPanel.classList.add('active');
            targetPanel.setAttribute('aria-hidden', 'false');
        }
        if (botao) {
            botao.classList.add('active');
            botao.setAttribute('aria-selected', 'true');
        }
    }

    // RF-02: Recálculo do Efeito do Lanche em tempo real
    function recalcularLanche() {
        const input = document.getElementById('valor_diario');
        let valorDiario = parseFloat(input.value);

        if (isNaN(valorDiario) || valorDiario <= 0) {
            valorDiario = 0;
        }

        const aporteMensal = valorDiario * 30;
        const taxa = 0.008;

        // Projeções
        const guardado6m = aporteMensal * 6;
        const total6m = calcularInvestimento(aporteMensal, 6, taxa);
        const lucro6m = total6m - guardado6m;

        const guardado1a = aporteMensal * 12;
        const total1a = calcularInvestimento(aporteMensal, 12, taxa);
        const lucro1a = total1a - guardado1a;

        const guardado3a = aporteMensal * 36;
        const total3a = calcularInvestimento(aporteMensal, 36, taxa);
        const lucro3a = total3a - guardado3a;

        // Atualização dos elementos no DOM
        document.getElementById('res-diario-txt').textContent = formatarMoeda(valorDiario) + '/dia';
        document.getElementById('res-mensal-txt').textContent = formatarMoeda(aporteMensal) + '/mês';

        document.getElementById('val-proj-6m').textContent = formatarMoeda(total6m);
        document.getElementById('val-guardado-6m').textContent = formatarMoeda(guardado6m);
        document.getElementById('val-lucro-6m').textContent = '+ ' + formatarMoeda(lucro6m);

        document.getElementById('val-proj-1a').textContent = formatarMoeda(total1a);
        document.getElementById('val-guardado-1a').textContent = formatarMoeda(guardado1a);
        document.getElementById('val-lucro-1a').textContent = '+ ' + formatarMoeda(lucro1a);

        document.getElementById('val-proj-3a').textContent = formatarMoeda(total3a);
        document.getElementById('val-guardado-3a').textContent = formatarMoeda(guardado3a);
        document.getElementById('val-lucro-3a').textContent = '+ ' + formatarMoeda(lucro3a) + ' 🔥';

        // Atualiza estado visual das pills rápidas
        sincronizarPillsLanche(valorDiario);
    }

    function definirValorDiario(val) {
        const input = document.getElementById('valor_diario');
        input.value = Number(val).toFixed(2);
        recalcularLanche();
    }

    function sincronizarPillsLanche(valAtual) {
        document.querySelectorAll('#tab-lanche .quick-pill-btn').forEach(function(pill) {
            const matches = pill.textContent.includes('R$ ' + Math.round(valAtual)) && Math.abs(parseFloat(pill.textContent.match(/R\$\s*(\d+)/)?.[1] || 0) - valAtual) < 0.01;
            pill.classList.toggle('active', matches);
        });
    }

    // RF-03: Recálculo da Regra 50-30-20 em tempo real
    function recalcularRegra() {
        const input = document.getElementById('renda_mensal');
        let renda = parseFloat(input.value);

        if (isNaN(renda) || renda <= 0) {
            renda = 0;
        }

        const nec = renda * 0.50;
        const des = renda * 0.30;
        const fut = renda * 0.20;

        document.getElementById('val-regra-nec').textContent = formatarMoeda(nec);
        document.getElementById('val-regra-des').textContent = formatarMoeda(des);
        document.getElementById('val-regra-fut').textContent = formatarMoeda(fut);
        document.getElementById('dica-futuro-val').textContent = formatarMoeda(fut);

        sincronizarPillsRegra(renda);
    }

    function definirRendaMensal(val) {
        const input = document.getElementById('renda_mensal');
        input.value = Number(val).toFixed(2);
        recalcularRegra();
    }

    function sincronizarPillsRegra(valAtual) {
        document.querySelectorAll('#tab-regra .quick-pill-btn').forEach(function(pill) {
            const match = pill.textContent.match(/R\$\s*(\d+)/);
            const num = match ? parseFloat(match[1]) : null;
            pill.classList.toggle('active', num !== null && Math.abs(num - valAtual) < 0.01);
        });
    }
    </script>
</body>
</html>
