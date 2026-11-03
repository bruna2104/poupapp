<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();

// Valores padrão para o simulador diário
$valor_diario = isset($_GET['valor_diario']) ? floatval($_GET['valor_diario']) : 5.00;
if ($valor_diario <= 0) $valor_diario = 5.00;

// Cálculos de economia diária
$dias_mes = 30;
$valor_mensal_equivalente = $valor_diario * $dias_mes;

// Taxa média simples de rendimento anual (ex: CDB 100% CDI ~ 10.5% ao ano => aprox 0.8% ao mês)
$taxa_mensal = 0.008;

// Função juros compostos com aportes mensais
if (!function_exists('simular_investimento')) {
    function simular_investimento($aporte_mensal, $meses, $taxa) {
        $acumulado = 0;
        for ($i = 1; $i <= $meses; $i++) {
            $acumulado = ($acumulado + $aporte_mensal) * (1 + $taxa);
        }
        return $acumulado;
    }
}

$total_guardado_6m = $valor_mensal_equivalente * 6;
$total_com_juros_6m = simular_investimento($valor_mensal_equivalente, 6, $taxa_mensal);

$total_guardado_1a = $valor_mensal_equivalente * 12;
$total_com_juros_1a = simular_investimento($valor_mensal_equivalente, 12, $taxa_mensal);

$total_guardado_3a = $valor_mensal_equivalente * 36;
$total_com_juros_3a = simular_investimento($valor_mensal_equivalente, 36, $taxa_mensal);

// Calculadora 50-30-20
$renda_mensal = isset($_GET['renda_mensal']) ? floatval($_GET['renda_mensal']) : 200.00;
if ($renda_mensal <= 0) $renda_mensal = 200.00;

$necessidades = $renda_mensal * 0.50;
$desejos = $renda_mensal * 0.30;
$futuro = $renda_mensal * 0.20;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador do Futuro - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 8px;
            flex-wrap: wrap;
        }

        .tab-btn {
            background: none;
            border: none;
            font-size: 1rem;
            font-weight: 700;
            color: #64748b;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tab-btn.active {
            background-color: var(--azul);
            color: #ffffff;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .quick-badges {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .quick-badge-btn {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .quick-badge-btn:hover, .quick-badge-btn.selected {
            background: var(--verde);
            color: white;
            border-color: var(--verde);
        }

        .comparacao-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            padding: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <div style="margin-bottom: 24px;">
            <h2 style="font-size: 1.8rem; color: #0f172a; margin-bottom: 6px;">🚀 Simuladores Financeiros</h2>
            <p style="color: #64748b; font-size: 1rem;">
                Descubra o poder que pequenas quantias têm quando você cria constância.
            </p>
        </div>

        <!-- Seletor de Abas -->
        <div class="tabs">
            <button class="tab-btn active" onclick="trocarAba('simulador-tempo', this)">⚡ O Efeito do Lanche (Diário)</button>
            <button class="tab-btn" onclick="trocarAba('simulador-regra', this)">⚖️ Regra 50-30-20 da Mesada</button>
        </div>

        <!-- ABA 1: SIMULADOR DIÁRIO -->
        <div id="simulador-tempo" class="tab-content active">
            <div class="simulador-card">
                <h3 style="color: #0f172a; margin-bottom: 8px;">Quanto você gasta com besteira por dia?</h3>
                <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 20px;">
                    Seja aquele refrigerante, salgado, doce ou bala que você compra no intervalo. E se você guardasse esse valor?
                </p>

                <form method="GET" action="simulador.php" style="margin-bottom: 24px;">
                    <div class="form-group" style="max-width: 320px;">
                        <label for="valor_diario">Valor que você pode poupar por dia (R$):</label>
                        <input type="number" step="0.50" min="1" max="100" id="valor_diario" name="valor_diario" value="<?php echo number_format($valor_diario, 2, '.', ''); ?>" onchange="this.form.submit()">
                    </div>

                    <div class="quick-badges">
                        <span style="font-size: 0.85rem; color: #64748b; align-self: center;">Sugestões rápidas:</span>
                        <a href="simulador.php?valor_diario=2" class="quick-badge-btn <?php echo ($valor_diario == 2) ? 'selected' : ''; ?>">🍬 R$ 2,00 (Um doce)</a>
                        <a href="simulador.php?valor_diario=5" class="quick-badge-btn <?php echo ($valor_diario == 5) ? 'selected' : ''; ?>">🥤 R$ 5,00 (Refrigerante)</a>
                        <a href="simulador.php?valor_diario=10" class="quick-badge-btn <?php echo ($valor_diario == 10) ? 'selected' : ''; ?>">🍔 R$ 10,00 (Salgado + Refri)</a>
                    </div>
                </form>

                <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; padding: 16px 20px; border-radius: 12px; margin-bottom: 24px;">
                    <span style="color: #166534; font-weight: 700; font-size: 1.05rem;">
                        💡 Economizando <strong>R$ <?php echo number_format($valor_diario, 2, ',', '.'); ?>/dia</strong>, são <strong>R$ <?php echo number_format($valor_mensal_equivalente, 2, ',', '.'); ?>/mês</strong> que deixam de ir para o ralo!
                    </span>
                </div>

                <h4 style="color: #334155; font-size: 1.1rem; margin-bottom: 12px;">Seu dinheiro acumulado ao longo do tempo:</h4>
                <div class="resultado-grid">
                    <div class="resultado-item">
                        <span>📅 Em 6 Meses</span>
                        <strong>R$ <?php echo number_format($total_com_juros_6m, 2, ',', '.'); ?></strong>
                        <small style="display: block; color: #64748b; margin-top: 6px; font-size: 0.78rem;">
                            Guardado: R$ <?php echo number_format($total_guardado_6m, 2, ',', '.'); ?><br>
                            Rendeu: +R$ <?php echo number_format($total_com_juros_6m - $total_guardado_6m, 2, ',', '.'); ?>
                        </small>
                    </div>

                    <div class="resultado-item">
                        <span>🎓 Em 1 Ano</span>
                        <strong>R$ <?php echo number_format($total_com_juros_1a, 2, ',', '.'); ?></strong>
                        <small style="display: block; color: #64748b; margin-top: 6px; font-size: 0.78rem;">
                            Guardado: R$ <?php echo number_format($total_guardado_1a, 2, ',', '.'); ?><br>
                            Rendeu: +R$ <?php echo number_format($total_com_juros_1a - $total_guardado_1a, 2, ',', '.'); ?>
                        </small>
                    </div>

                    <div class="resultado-item destaque">
                        <span>🏆 Fim do Ensino Médio (3 Anos)</span>
                        <strong>R$ <?php echo number_format($total_com_juros_3a, 2, ',', '.'); ?></strong>
                        <small style="display: block; color: #047857; margin-top: 6px; font-weight: 600; font-size: 0.8rem;">
                            Guardado: R$ <?php echo number_format($total_guardado_3a, 2, ',', '.'); ?><br>
                            Lucro dos Juros: +R$ <?php echo number_format($total_com_juros_3a - $total_guardado_3a, 2, ',', '.'); ?> 🔥
                        </small>
                    </div>
                </div>

                <div class="comparacao-card">
                    <h4 style="color: #0f172a; margin-bottom: 8px;">O que dá para fazer com esse valor em 3 anos?</h4>
                    <p style="color: #475569; font-size: 0.95rem; line-height: 1.6;">
                        Com <strong>R$ <?php echo number_format($total_com_juros_3a, 2, ',', '.'); ?></strong>, você pode bancar a sua viagem de formatura do 3º ano, comprar um notebook para a faculdade, pagar sua carteira de motorista (CNH) ou ter a tranquilidade de começar a vida adulta sem aperto!
                    </p>
                    <a href="metas.php" class="btn-primary" style="margin-top: 14px; text-decoration: none;">
                        🎯 Criar uma meta com esse valor agora
                    </a>
                </div>
            </div>
        </div>

        <!-- ABA 2: REGRA 50-30-20 -->
        <div id="simulador-regra" class="tab-content">
            <div class="simulador-card">
                <h3 style="color: #0f172a; margin-bottom: 8px;">A Regra 50-30-20 adaptada para Estudantes</h3>
                <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 20px;">
                    O segredo para nunca ficar sem dinheiro não é ganhar rios de dinheiro, é saber dividir o que você recebe.
                </p>

                <form method="GET" action="simulador.php" style="margin-bottom: 24px;">
                    <div class="form-group" style="max-width: 320px;">
                        <label for="renda_mensal">Quanto você recebe por mês? (Mesada, freelance/renda extra, bolsa):</label>
                        <input type="number" step="10" min="20" max="10000" id="renda_mensal" name="renda_mensal" value="<?php echo number_format($renda_mensal, 2, '.', ''); ?>" onchange="this.form.submit()">
                    </div>

                    <div class="quick-badges">
                        <span style="font-size: 0.85rem; color: #64748b; align-self: center;">Exemplos comuns:</span>
                        <a href="simulador.php?renda_mensal=100" class="quick-badge-btn <?php echo ($renda_mensal == 100) ? 'selected' : ''; ?>">R$ 100 (Mesada básica)</a>
                        <a href="simulador.php?renda_mensal=250" class="quick-badge-btn <?php echo ($renda_mensal == 250) ? 'selected' : ''; ?>">R$ 250 (Mesada + Freelances)</a>
                        <a href="simulador.php?renda_mensal=700" class="quick-badge-btn <?php echo ($renda_mensal == 700) ? 'selected' : ''; ?>">R$ 700 (Jovem Aprendiz / Estágio)</a>
                    </div>
                </form>

                <div class="resultado-grid">
                    <div class="resultado-item" style="border-top: 4px solid #3b82f6;">
                        <span style="color: #1d4ed8;">50% - Necessidades Básicas</span>
                        <strong>R$ <?php echo number_format($necessidades, 2, ',', '.'); ?></strong>
                        <p style="font-size: 0.82rem; color: #64748b; margin-top: 8px;">
                            Passagem de ônibus, material escolar essencial, recarga de celular, lanche obrigatório.
                        </p>
                    </div>

                    <div class="resultado-item" style="border-top: 4px solid var(--laranja);">
                        <span style="color: #b45309;">30% - Lazer e Desejos</span>
                        <strong>R$ <?php echo number_format($desejos, 2, ',', '.'); ?></strong>
                        <p style="font-size: 0.82rem; color: #64748b; margin-top: 8px;">
                            Cinema com os amigos, assinaturas (Spotify/Netflix), açaí, skins de jogos.
                        </p>
                    </div>

                    <div class="resultado-item destaque" style="border-top: 4px solid var(--verde);">
                        <span style="color: #15803d;">20% - Seu Futuro (Poupança)</span>
                        <strong>R$ <?php echo number_format($futuro, 2, ',', '.'); ?></strong>
                        <p style="font-size: 0.82rem; color: #047857; margin-top: 8px;">
                            Dinheiro intocável! Vai direto para suas metas ou fundo de emergência no PoupApp.
                        </p>
                    </div>
                </div>

                <div style="margin-top: 24px; padding: 18px; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1; font-size: 0.95rem; color: #334155;">
                    💡 <strong>Dica de Ouro:</strong> Pague-se primeiro! Assim que cair a sua mesada ou pagamento, separe imediatamente os <strong>R$ <?php echo number_format($futuro, 2, ',', '.'); ?></strong> antes de começar a gastar. O que sobra é o que você tem para o mês!
                </div>
            </div>
        </div>

    </div>

    <script>
    function trocarAba(abaId, elemento) {
        // Esconde todas as abas
        document.querySelectorAll('.tab-content').forEach(function(tab) {
            tab.classList.remove('active');
        });
        document.querySelectorAll('.tab-btn').forEach(function(btn) {
            btn.classList.remove('active');
        });

        // Ativa a selecionada
        var alvo = document.getElementById(abaId);
        if (alvo) alvo.classList.add('active');
        if (elemento) elemento.classList.add('active');
    }
    </script>

</body>
</html>
