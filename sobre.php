<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre o Projeto - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .sobre-hero {
            background: linear-gradient(135deg, var(--azul-escuro), var(--azul));
            color: #ffffff;
            padding: 40px 32px;
            border-radius: 16px;
            margin-bottom: 28px;
        }
        .sobre-badge {
            display: inline-block;
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.35);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .card-academico {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            margin-bottom: 24px;
        }
        .card-academico h3 {
            color: #0f172a;
            font-size: 1.3rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-academico p, .card-academico li {
            color: #475569;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .bncc-box {
            background-color: #f0fdf4;
            border-left: 5px solid var(--verde);
            padding: 18px 22px;
            border-radius: 0 12px 12px 0;
            margin: 16px 0;
        }
        .tech-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-top: 14px;
        }
        .tech-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px;
        }
        .tech-item strong {
            display: block;
            color: #0f172a;
            font-size: 0.95rem;
            margin-bottom: 4px;
        }
        .tech-item span {
            color: #64748b;
            font-size: 0.82rem;
        }
        .ficha-tecnica {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
        }
        .ficha-tecnica table {
            width: 100%;
            border-collapse: collapse;
        }
        .ficha-tecnica td {
            padding: 8px 6px;
            font-size: 0.9rem;
            border-bottom: 1px dashed #fde68a;
        }
        .ficha-tecnica td:first-child {
            font-weight: 700;
            color: #92400e;
            width: 35%;
        }
        .ficha-tecnica td:last-child {
            color: #78350f;
        }
    </style>
</head>
<body>

    <div class="container container-estreito">
        <?php include 'header.php'; ?>

        <div class="sobre-hero">
            <span class="sobre-badge">🎓 Projeto de Extensão & Faculdade</span>
            <h2 style="font-size: 2rem; margin-bottom: 8px;">PoupApp: Educação Financeira Jovem</h2>
            <p style="color: #cbd5e1; font-size: 0.98rem; line-height: 1.5; margin: 0;">
                Uma aplicação web desenvolvida como projeto acadêmico universitário com o objetivo de democratizar e desmistificar a educação financeira para alunos do Ensino Médio.
            </p>
        </div>

        <!-- 1. Justificativa Pedagógica & BNCC -->
        <section class="card-academico">
            <h3><span>📚</span> Alinhamento Pedagógico (BNCC)</h3>
            <p>
                A <strong>Base Nacional Comum Curricular (BNCC)</strong> estabelece a <em>Educação Financeira</em> como um dos Temas Contemporâneos Transversais obrigatórios para o Ensino Médio, integrando a área de Matemática e Ciências Humanas e Sociais Aplicadas.
            </p>
            
            <div class="bncc-box">
                <strong style="color: #166534; display: block; margin-bottom: 6px;">🎯 Competências e Habilidades Trabalhadas:</strong>
                <ul style="margin-left: 20px;">
                    <li><strong>Planejamento e Autonomia:</strong> Capacidade de elaborar e gerenciar orçamentos pessoais considerando despesas fixas, variáveis e poupança.</li>
                    <li><strong>Consumo Consciente:</strong> Discernimento entre necessidades básicas e desejos imediatos (combate ao consumo por impulso).</li>
                    <li><strong>Matemática Financeira Aplicada:</strong> Compreensão prática de juros simples e compostos, inflação e rendimento no tempo.</li>
                </ul>
            </div>
        </section>

        <!-- 2. Metodologia do Sistema -->
        <section class="card-academico">
            <h3><span>💡</span> Metodologia Adotada</h3>
            <p>Para atrair e prender a atenção do público jovem (14 a 18 anos), a plataforma foi estruturada em três pilares pedagógicos:</p>
            <ul style="margin-left: 20px; margin-top: 10px; display: flex; flex-direction: column; gap: 10px;">
                <li>
                    <strong>1. Gamificação Ativa:</strong> Sistema de acúmulo de pontos de experiência (XP), títulos de evolução (do <em>Iniciante</em> ao <em>Mestre</em>) e medalhas de conquista ao cumprir metas e quizzes.
                </li>
                <li>
                    <strong>2. Microlearning:</strong> Dicas financeiras curtas e objetivas (leitura em 2 a 4 minutos) com linguagem acessível e foco no "Desafio Prático do Dia".
                </li>
                <li>
                    <strong>3. Aplicação Real do Dia a Dia:</strong> Simulador baseado no valor real de lanches e refrigerantes, e aplicação da regra 50-30-20 na mesada e primeiros estágios.
                </li>
            </ul>
        </section>

        <!-- 3. Arquitetura e Tecnologias -->
        <section class="card-academico">
            <h3><span>💻</span> Arquitetura e Tecnologias Desenvolvidas</h3>
            <p>O projeto foi construído priorizando performance, clareza didática de código e compatibilidade completa com o ambiente padrão acadêmico XAMPP:</p>

            <div class="tech-grid">
                <div class="tech-item">
                    <strong>🐘 PHP 8 Moderno</strong>
                    <span>Back-end com PDO, sessões seguras e auto-migração de tabelas.</span>
                </div>
                <div class="tech-item">
                    <strong>🗄️ MySQL / MariaDB</strong>
                    <span>Modelagem relacional de usuários, metas de poupança e histórico de quizzes.</span>
                </div>
                <div class="tech-item">
                    <strong>🎨 CSS3 Responsivo</strong>
                    <span>Design System moderno, acessível e otimizado para celulares e desktops.</span>
                </div>
                <div class="tech-item">
                    <strong>⚡ JavaScript Vanilla</strong>
                    <span>Interatividade dinâmica nos quizzes, formulários e cálculos de juros.</span>
                </div>
            </div>

            <div class="ficha-tecnica">
                <h4 style="color: #92400e; margin-bottom: 12px; font-size: 1rem;">📋 Ficha de Identificação Acadêmica</h4>
                <table>
                    <tr>
                        <td>Projeto:</td>
                        <td>PoupApp — Plataforma Web de Educação Financeira</td>
                    </tr>
                    <tr>
                        <td>Público-Alvo:</td>
                        <td>Estudantes do Ensino Médio (1º, 2º e 3º anos)</td>
                    </tr>
                    <tr>
                        <td>Ambiente:</td>
                        <td>Apache / PHP 8 / MySQL (XAMPP Localhost)</td>
                    </tr>
                    <tr>
                        <td>Segurança:</td>
                        <td>Criptografia com <code>password_hash(BCRYPT)</code> e PDO Prepared Statements contra SQL Injection</td>
                    </tr>
                    <tr>
                        <td>Finalidade:</td>
                        <td>Trabalho e Avaliação de Disciplina Universitária</td>
                    </tr>
                </table>
            </div>
        </section>

    </div>

</body>
</html>
