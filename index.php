<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();
$nivel_info = $usuario_atual ? calcular_nivel($usuario_atual['xp']) : null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PoupApp - Educação Financeira para Jovens</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ---------- Boas-Vindas Estudante Logado (RF-05) ---------- */
        .user-welcome-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 22px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .user-welcome-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-welcome-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .user-welcome-title {
            color: #0f172a;
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0 0 2px 0;
        }

        .user-welcome-meta {
            color: #64748b;
            font-size: 0.85rem;
            margin: 0;
        }

        .user-welcome-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .user-welcome-btn {
            padding: 7px 14px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            color: #334155;
            background: #ffffff;
            transition: all 0.15s ease;
        }

        .user-welcome-btn:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .user-welcome-btn-primary {
            background: var(--verde);
            border-color: var(--verde);
            color: #ffffff;
        }

        .user-welcome-btn-primary:hover {
            background: var(--verde-escuro);
            border-color: var(--verde-escuro);
            color: #ffffff;
        }

        /* ---------- Hero Minimalista (RF-01) ---------- */
        .hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 56px 44px;
            border-radius: 20px;
            margin-bottom: 40px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
        }

        .hero-badge-wrapper {
            margin-bottom: 20px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(34, 197, 94, 0.12);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.28);
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .hero-title {
            font-size: 2.35rem;
            font-weight: 800;
            line-height: 1.22;
            max-width: 760px;
            margin-bottom: 16px;
            letter-spacing: -0.02em;
            color: #f8fafc;
        }

        .hero-highlight {
            color: #4ade80;
        }

        .hero-text {
            font-size: 1.05rem;
            color: #94a3b8;
            max-width: 620px;
            margin-bottom: 30px;
            line-height: 1.55;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background-color: var(--verde);
            color: #ffffff;
            padding: 13px 26px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.15s, transform 0.1s;
            box-shadow: 0 4px 14px rgba(34, 197, 94, 0.25);
        }

        .btn-hero-primary:hover {
            background-color: var(--verde-escuro);
            transform: translateY(-1px);
        }

        .btn-hero-secondary {
            background-color: rgba(255, 255, 255, 0.08);
            color: #f1f5f9;
            padding: 13px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.18);
            display: inline-flex;
            align-items: center;
            transition: background 0.15s, border-color 0.15s;
        }

        .btn-hero-secondary:hover {
            background-color: rgba(255, 255, 255, 0.14);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 24px;
        }

        .stat-item strong {
            display: block;
            font-size: 1.15rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 2px;
        }

        .stat-item span {
            font-size: 0.82rem;
            color: #94a3b8;
        }

        /* ---------- Cabeçalhos de Seções ---------- */
        .section-header {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 28px auto;
        }

        .section-tag {
            display: inline-block;
            color: var(--azul);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .section-title {
            font-size: 1.85rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        .section-subtitle {
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.5;
            margin: 0;
        }

        /* ---------- Seção Transição Jovem-Adulto (RF-02) ---------- */
        .secao-transicao {
            margin-bottom: 48px;
        }

        .fase-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .fase-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px 22px;
            transition: transform 0.15s, border-color 0.15s, box-shadow 0.15s;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }

        .fase-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        }

        .fase-icon {
            font-size: 1.6rem;
            display: inline-block;
            margin-bottom: 14px;
        }

        .fase-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .fase-card p {
            font-size: 0.92rem;
            color: #64748b;
            line-height: 1.5;
            margin: 0;
        }

        /* ---------- Módulos Rápidos (RF-03) ---------- */
        .secao-modulos {
            margin-bottom: 48px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .step-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-decoration: none;
            color: inherit;
            transition: transform 0.15s, border-color 0.15s, box-shadow 0.15s;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }

        .step-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .step-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .step-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .step-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .step-card p {
            color: #64748b;
            font-size: 0.92rem;
            line-height: 1.5;
            margin: 0 0 18px 0;
        }

        .step-link {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--azul);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: auto;
            transition: gap 0.15s ease, color 0.15s ease;
        }

        .step-card:hover .step-link {
            gap: 10px;
            color: var(--verde-escuro);
        }

        /* ---------- Insight do Dia (RF-04) ---------- */
        .secao-insight {
            margin-bottom: 48px;
        }

        .dica-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px 32px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            display: flex;
            gap: 24px;
            align-items: flex-start;
        }

        .dica-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 12px;
            background-color: #fef3c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .dica-pill {
            display: inline-block;
            background-color: #f1f5f9;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .dica-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .dica-card p {
            color: #475569;
            font-size: 0.95rem;
            line-height: 1.55;
            margin-bottom: 16px;
        }

        .dica-exemplo-inline {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 0.88rem;
            color: #334155;
            margin-bottom: 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .dica-exemplo-inline strong {
            color: var(--verde-escuro);
        }

        .dica-link {
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            color: var(--azul);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s, gap 0.15s;
        }

        .dica-link:hover {
            color: var(--verde-escuro);
            gap: 10px;
        }

        /* Rodapé */
        .site-footer {
            background-color: #0f172a;
            color: #94a3b8;
            border-radius: 16px;
            padding: 24px 32px;
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 0.88rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .footer-brand {
            color: #ffffff;
            font-weight: 700;
        }

        /* Responsividade refinada */
        @media (max-width: 640px) {
            .hero {
                padding: 36px 20px !important;
            }
            .hero-title {
                font-size: 1.75rem !important;
            }
            .hero-stats {
                gap: 20px !important;
            }
            .hero-buttons {
                flex-direction: column;
            }
            .btn-hero-primary, .btn-hero-secondary {
                width: 100%;
                justify-content: center;
            }
            .dica-card {
                flex-direction: column !important;
                padding: 20px !important;
            }
            .fase-grid, .cards-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <main>
            <?php if ($usuario_atual): ?>
                <!-- Acolhimento do Estudante Logado (RF-05) -->
                <div class="user-welcome-card">
                    <div class="user-welcome-info">
                        <div class="user-welcome-avatar">
                            <span><?php echo $nivel_info['badge']; ?></span>
                        </div>
                        <div>
                            <h2 class="user-welcome-title">
                                Olá, <?php echo htmlspecialchars($usuario_atual['nome']); ?>!
                            </h2>
                            <p class="user-welcome-meta">
                                Nível: <strong><?php echo htmlspecialchars($nivel_info['titulo']); ?></strong> • <strong><?php echo (int)$usuario_atual['xp']; ?> XP</strong>
                            </p>
                        </div>
                    </div>
                    <div class="user-welcome-actions">
                        <a href="metas.php" class="user-welcome-btn user-welcome-btn-primary">Minhas Metas</a>
                        <a href="simulador.php" class="user-welcome-btn">Simulador</a>
                        <a href="ranking.php" class="user-welcome-btn">Ranking</a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Hero: Topo Minimalista (RF-01) -->
            <section class="hero">
                <div class="hero-badge-wrapper">
                    <span class="hero-badge">Educação Financeira • Ensino Médio</span>
                </div>
                <h1 class="hero-title">
                    Do primeiro bico à sua independência: <span class="hero-highlight">aprenda a cuidar do seu dinheiro</span> antes que a vida adulta te cobre.
                </h1>
                <p class="hero-text">
                    Metas reais, simulações sem complicação e hábitos práticos para você conquistar sua liberdade financeira sem passar aperto.
                </p>
                <div class="hero-buttons">
                    <a href="metas.php" class="btn-hero-primary">Criar minha primeira meta →</a>
                    <a href="simulador.php" class="btn-hero-secondary">Simular meu futuro</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <strong>Metas ativas</strong>
                        <span>Planejamento no seu ritmo</span>
                    </div>
                    <div class="stat-item">
                        <strong>Regra 50-30-20</strong>
                        <span>Equilíbrio para o dia a dia</span>
                    </div>
                    <div class="stat-item">
                        <strong>Quizzes práticos</strong>
                        <span>Aprenda com desafios reais</span>
                    </div>
                </div>
            </section>

            <!-- Seção de Transição: "O que muda nessa fase?" (RF-02) -->
            <section class="secao-transicao">
                <div class="section-header">
                    <span class="section-tag">Transição</span>
                    <h2 class="section-title">O que muda nessa fase?</h2>
                    <p class="section-subtitle">A escola não ensina a lidar com boletos, mas entender o básico agora muda completamente o seu futuro.</p>
                </div>
                <div class="fase-grid">
                    <div class="fase-card">
                        <span class="fase-icon">🎒</span>
                        <h3>Mesada & Bicos</h3>
                        <p>Parar de ver o dinheiro evaporar no primeiro final de semana.</p>
                    </div>
                    <div class="fase-card">
                        <span class="fase-icon">💼</span>
                        <h3>Primeiro Trabalho</h3>
                        <p>Entender o valor da hora trabalhada e evitar dívidas no cartão.</p>
                    </div>
                    <div class="fase-card">
                        <span class="fase-icon">🎓</span>
                        <h3>Faculdade & Liberdade</h3>
                        <p>Conquistar CNH, formatura ou morar sozinho sem aperto.</p>
                    </div>
                </div>
            </section>

            <!-- Módulos Rápidos (RF-03) -->
            <section class="secao-modulos">
                <div class="section-header">
                    <span class="section-tag">Ferramentas</span>
                    <h2 class="section-title">Módulos rápidos para começar</h2>
                    <p class="section-subtitle">Direto ao ponto, sem enrolação e focado na sua prática diária.</p>
                </div>
                <div class="cards-grid">
                    <a href="metas.php" class="step-card">
                        <div>
                            <div class="step-card-header">
                                <span class="step-icon">🎯</span>
                                <h3>Metas Claras</h3>
                            </div>
                            <p>Defina prazos e acompanhe o cofrinho.</p>
                        </div>
                        <span class="step-link">Acessar metas <span>→</span></span>
                    </a>

                    <a href="simulador.php" class="step-card">
                        <div>
                            <div class="step-card-header">
                                <span class="step-icon">🚀</span>
                                <h3>Simulador do Futuro</h3>
                            </div>
                            <p>O efeito de poupar R$ 5 por dia até o 3º ano.</p>
                        </div>
                        <span class="step-link">Fazer simulação <span>→</span></span>
                    </a>

                    <a href="quizzes.php" class="step-card">
                        <div>
                            <div class="step-card-header">
                                <span class="step-icon">🏆</span>
                                <h3>Desafios & Ranking</h3>
                            </div>
                            <p>Teste seus conhecimentos e dispute com a turma.</p>
                        </div>
                        <span class="step-link">Jogar quiz <span>→</span></span>
                    </a>
                </div>
            </section>

            <!-- Insight do Dia (RF-04) -->
            <section class="secao-insight">
                <div class="section-header">
                    <span class="section-tag">Insight do Dia</span>
                    <h2 class="section-title">Dica rápida</h2>
                </div>
                <div class="dica-card">
                    <span class="dica-icon">💡</span>
                    <div>
                        <span class="dica-pill">Regra dos 10% • Hábito de Ouro</span>
                        <h3>Pague a si mesmo primeiro</h3>
                        <p>
                            Guarde pelo menos <strong>10% de qualquer mesada ou bico</strong> antes de começar a gastar. Esse hábito simples cria sua reserva pessoal e evita aperto nos momentos inesperados.
                        </p>
                        <div class="dica-exemplo-inline">
                            <span>Exemplo: R$ 200 de renda</span>
                            <span>→</span>
                            <span><strong>R$ 20 guardados</strong> por mês</span>
                            <span>=</span>
                            <span><strong>R$ 240/ano</strong> na sua reserva</span>
                        </div>
                        <div>
                            <a href="dicas.php" class="dica-link">Ver todas as dicas financeiras →</a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div>
                <span class="footer-brand">🪙 PoupApp © <?php echo date('Y'); ?></span>
                <span style="display: block; font-size: 0.8rem; color: #94a3b8; margin-top: 4px;">
                    Projeto Acadêmico Universitário • Educação Financeira no Ensino Médio
                </span>
            </div>
            <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                <a href="index.php" style="color: #cbd5e1; text-decoration: none;">Início</a>
                <a href="metas.php" style="color: #cbd5e1; text-decoration: none;">Metas</a>
                <a href="simulador.php" style="color: #cbd5e1; text-decoration: none;">Simulador</a>
                <a href="quizzes.php" style="color: #cbd5e1; text-decoration: none;">Quizzes</a>
                <a href="ranking.php" style="color: #cbd5e1; text-decoration: none;">Ranking</a>
                <a href="sobre.php" style="color: #4ade80; font-weight: 700; text-decoration: none;">Sobre o Projeto (BNCC)</a>
            </div>
        </footer>

    </div>

</body>
</html>
