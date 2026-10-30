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
        /* ---------- Hero (topo da home) ---------- */
        .hero {
            background-color: var(--azul-escuro);
            background-image:
                radial-gradient(circle, rgba(255,255,255,0.18) 1.2px, transparent 1.2px),
                linear-gradient(135deg, var(--azul-escuro), var(--azul));
            background-size: 24px 24px, 100% 100%;
            color: #ffffff;
            padding: 50px 36px;
            border-radius: 16px;
            margin-bottom: 32px;
            box-shadow: 0 10px 25px rgba(30, 60, 114, 0.2);
        }

        .hero-badges-wrapper {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.35);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .hero-badge-academic {
            background: rgba(147, 197, 253, 0.2);
            color: #93c5fd;
            border: 1px solid rgba(147, 197, 253, 0.35);
        }

        .hero-title {
            font-size: 2.3rem;
            font-weight: 800;
            line-height: 1.25;
            max-width: 720px;
            margin-bottom: 16px;
        }

        .hero-highlight {
            color: #4ade80;
        }

        .hero-text {
            font-size: 1.05rem;
            color: #cbd5e1;
            max-width: 620px;
            margin-bottom: 28px;
            line-height: 1.5;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            margin-bottom: 36px;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background-color: var(--verde);
            color: #ffffff;
            padding: 14px 28px;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-hero-primary:hover {
            background-color: var(--verde-escuro);
            transform: translateY(-2px);
        }

        .btn-hero-secondary {
            background-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            padding: 14px 28px;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.25);
            display: inline-block;
            transition: background 0.2s;
        }
        .btn-hero-secondary:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            border-top: 1px solid rgba(255,255,255,0.15);
            padding-top: 24px;
        }

        .stat-item strong {
            display: block;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .stat-item span {
            font-size: 0.85rem;
            color: #94a3b8;
        }

        /* Boas-vindas personalizada */
        .user-welcome-card {
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            border: 1.5px solid #bbf7d0;
            border-radius: 16px;
            padding: 20px 26px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.08);
        }

        /* ---------- Cards dos Módulos ---------- */
        .proximo-passo {
            text-align: center;
            padding: 20px 0 10px 0;
        }

        .proximo-passo-label {
            display: block;
            color: var(--verde);
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .proximo-passo-title {
            font-size: 1.9rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 32px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
            text-align: left;
        }

        .step-card {
            background-color: #ffffff;
            border-radius: 16px;
            border-top: 5px solid var(--verde);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-left: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .step-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .step-card.step-card-simulador {
            border-top-color: var(--laranja);
        }

        .step-card.step-card-quiz {
            border-top-color: var(--azul);
        }

        .step-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background-color: #dcfce7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .step-card-simulador .step-icon {
            background-color: #fef3c7;
        }

        .step-card-quiz .step-icon {
            background-color: #dbeafe;
        }

        .step-badge {
            background-color: #dcfce7;
            color: #166534;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 12px;
        }

        .step-badge.step-badge-simulador {
            background-color: #fef3c7;
            color: #92400e;
        }

        .step-badge.step-badge-quiz {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .step-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .step-card p {
            color: #64748b;
            font-size: 0.92rem;
            margin-bottom: 16px;
            line-height: 1.45;
        }

        .step-checklist {
            list-style: none;
            margin-bottom: 22px;
        }

        .step-checklist li {
            color: #334155;
            font-size: 0.88rem;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .step-checklist li::before {
            content: "✓";
            color: var(--verde);
            font-weight: 800;
        }

        .step-card-simulador .step-checklist li::before {
            color: var(--laranja);
        }

        .step-card-quiz .step-checklist li::before {
            color: var(--azul);
        }

        .step-link {
            font-weight: 700;
            text-decoration: none;
            color: var(--verde);
            display: inline-block;
            margin-top: auto;
        }

        .step-card-simulador .step-link {
            color: #b45309;
        }

        .step-card-quiz .step-link {
            color: var(--azul);
        }

        /* ---------- Dica do Dia ---------- */
        .dica-dia {
            text-align: center;
            padding: 40px 0 10px 0;
        }

        .dica-dia-label {
            display: block;
            color: var(--laranja);
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .dica-dia-title {
            font-size: 1.9rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 30px;
        }

        .dica-card {
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
            border-left: 5px solid var(--laranja);
            border-radius: 16px;
            padding: 30px;
            text-align: left;
            display: flex;
            gap: 24px;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.08);
        }

        .dica-icon {
            width: 56px;
            height: 56px;
            min-width: 56px;
            border-radius: 14px;
            background-color: #fde68a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
        }

        .dica-tags {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .dica-tag {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 12px;
        }

        .dica-tag-data {
            background-color: #fde68a;
            color: #92400e;
        }

        .dica-tag-tema {
            background-color: #dcfce7;
            color: #166534;
        }

        .dica-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #92400e;
            margin-bottom: 10px;
        }

        .dica-card p {
            color: #78350f;
            font-size: 0.95rem;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .dica-stats {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .dica-stat {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 10px 16px;
            border: 1px solid #fde68a;
        }

        .dica-stat span {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #b45309;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .dica-stat strong {
            font-size: 1.15rem;
            color: #78350f;
        }

        .dica-link {
            font-weight: 800;
            text-decoration: none;
            color: #b45309;
            display: inline-block;
        }
        .dica-link:hover { text-decoration: underline; }

        /* Rodapé */
        .site-footer {
            background-color: var(--azul-escuro);
            color: #cbd5e1;
            border-radius: 16px;
            padding: 24px 32px;
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 0.9rem;
        }

        .footer-brand {
            color: #ffffff;
            font-weight: 800;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <main>
            <?php if ($usuario_atual): ?>
                <!-- Cartão de Boas-Vindas do Estudante Logado -->
                <div class="user-welcome-card">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <span style="font-size: 2.2rem;"><?php echo $nivel_info['badge']; ?></span>
                        <div>
                            <h3 style="color: #0f172a; font-size: 1.15rem; margin-bottom: 2px;">
                                E aí, <?php echo htmlspecialchars($usuario_atual['nome']); ?>!
                            </h3>
                            <p style="color: #64748b; font-size: 0.88rem; margin: 0;">
                                Nível atual: <strong><?php echo htmlspecialchars($nivel_info['titulo']); ?></strong> | Você tem <strong><?php echo (int)$usuario_atual['xp']; ?> XP</strong> acumulados.
                            </p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <a href="metas.php" class="btn-primary" style="padding: 8px 16px; font-size: 0.88rem; text-decoration: none;">Minhas Metas</a>
                        <a href="ranking.php" class="btn-primary" style="background: var(--azul); padding: 8px 16px; font-size: 0.88rem; text-decoration: none;">Ver Ranking</a>
                        <a href="simulador.php" class="btn-primary" style="background: var(--laranja); padding: 8px 16px; font-size: 0.88rem; text-decoration: none;">Simular Lanche</a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Hero: topo de destaque da home -->
            <section class="hero">
                <div class="hero-badges-wrapper">
                    <span class="hero-badge">⚡ Educação Financeira Jovem</span>
                    <a href="sobre.php" class="hero-badge hero-badge-academic" style="text-decoration: none;">
                        🎓 Projeto Acadêmico • Alinhado à BNCC
                    </a>
                </div>
                <h2 class="hero-title">
                    Aprenda a cuidar <span class="hero-highlight">do seu dinheiro</span> e realize seus sonhos no Ensino Médio!
                </h2>
                <p class="hero-text">
                    A plataforma completa feita sob medida para estudantes: defina metas de economia, simule o poder de poupar seu lanche e dispute o ranking da turma com quizzes interativos.
                </p>
                <div class="hero-buttons">
                    <a href="metas.php" class="btn-hero-primary">Definir Minha Primeira Meta →</a>
                    <a href="simulador.php" class="btn-hero-secondary">🚀 Simulador de Mesada</a>
                    <a href="quizzes.php" class="btn-hero-secondary">🏆 Ver Quizzes</a>
                    <a href="ranking.php" class="btn-hero-secondary">🥇 Ranking da Turma</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <strong>BNCC</strong>
                        <span>Tema Transversal</span>
                    </div>
                    <div class="stat-item">
                        <strong>Metas & XP</strong>
                        <span>Gamificação Ativa</span>
                    </div>
                    <div class="stat-item">
                        <strong>Regra 50-30-20</strong>
                        <span>Para Estudantes</span>
                    </div>
                </div>
            </section>

            <!-- Escolha seu próximo passo -->
            <section class="proximo-passo">
                <span class="proximo-passo-label">Por onde começar</span>
                <h2 class="proximo-passo-title">Escolha seu próximo passo</h2>

                <div class="cards-grid">

                    <!-- Card 1: Metas -->
                    <div class="step-card">
                        <div>
                            <div class="step-card-top">
                                <span class="step-icon">🎯</span>
                                <span class="step-badge">Foco</span>
                            </div>
                            <h3>Minhas Metas</h3>
                            <p>Defina objetivos reais (tênis, celular, formatura) e acompanhe seu cofrinho digital.</p>
                            <ul class="step-checklist">
                                <li>Crie metas com barra de progresso</li>
                                <li>Previsão de quanto tempo falta</li>
                                <li>Desbloqueie medalhas ao poupar</li>
                            </ul>
                        </div>
                        <a href="metas.php" class="step-link">Ver minhas metas →</a>
                    </div>

                    <!-- Card 2: Novo Simulador -->
                    <div class="step-card step-card-simulador">
                        <div>
                            <div class="step-card-top">
                                <span class="step-icon">🚀</span>
                                <span class="step-badge step-badge-simulador">Interativo</span>
                            </div>
                            <h3>Simulador do Futuro</h3>
                            <p>Descubra quanto você terá no fim do 3º ano economizando apenas R$ 2 ou R$ 5 por dia.</p>
                            <ul class="step-checklist">
                                <li>Efeito do lanche e salgado</li>
                                <li>Juros compostos para estudantes</li>
                                <li>Divisão inteligente da mesada (50-30-20)</li>
                            </ul>
                        </div>
                        <a href="simulador.php" class="step-link">Simular agora →</a>
                    </div>

                    <!-- Card 3: Quizzes -->
                    <div class="step-card step-card-quiz">
                        <div>
                            <div class="step-card-top">
                                <span class="step-icon">🏆</span>
                                <span class="step-badge step-badge-quiz">3 Desafios</span>
                            </div>
                            <h3>Desafios do Quiz</h3>
                            <p>Teste seus conhecimentos com perguntas do dia a dia e suba no ranking da turma.</p>
                            <ul class="step-checklist">
                                <li>Poupança, Consumo e Juros</li>
                                <li>Feedback didático em cada resposta</li>
                                <li>Ganhe XP e dispute o pódio</li>
                            </ul>
                        </div>
                        <a href="quizzes.php" class="step-link">Jogar agora →</a>
                    </div>

                </div>
            </section>

            <!-- Dica Financeira do Dia -->
            <section class="dica-dia">
                <span class="dica-dia-label">Aprenda todo dia</span>
                <h2 class="dica-dia-title">Dica Financeira em Destaque</h2>

                <div class="dica-card">
                    <span class="dica-icon">💡</span>
                    <div>
                        <div class="dica-tags">
                            <span class="dica-tag dica-tag-data">Hábito de Ouro</span>
                            <span class="dica-tag dica-tag-tema">Poupança</span>
                        </div>
                        <h3>A Regra dos 10%: o primeiro hábito de quem poupa de verdade</h3>
                        <p>
                            Guarde pelo menos <strong>10% da sua mesada ou bico</strong> todo mês — antes de gastar qualquer coisa.
                            Em 12 meses, você terá uma reserva que te protege de qualquer aperto ou imprevisto.
                        </p>
                        <div class="dica-stats">
                            <div class="dica-stat">
                                <span>Mesada / Renda</span>
                                <strong>R$ 200,00</strong>
                            </div>
                            <div class="dica-stat">
                                <span>10% guardado</span>
                                <strong>R$ 20,00/mês</strong>
                            </div>
                            <div class="dica-stat">
                                <span>Em 12 meses</span>
                                <strong>R$ 240,00 🔥</strong>
                            </div>
                        </div>
                        <a href="dicas.php" class="dica-link">Ver todas as dicas financeiras →</a>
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
