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
        /* ---------- Cabeçalho Executivo (RF-01) ---------- */
        .sobre-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 36px 32px 28px;
            border-radius: 18px;
            margin-bottom: 28px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
        }

        .sobre-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .sobre-hero h2 {
            font-size: 1.9rem;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.02em;
            color: #f8fafc;
            margin-bottom: 12px;
        }

        .sobre-hero-desc {
            color: #94a3b8;
            font-size: 0.96rem;
            line-height: 1.6;
            margin: 0;
            max-width: 660px;
        }

        .sobre-metrics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 24px;
            padding-top: 20px;
        }

        .sobre-metric-item strong {
            display: block;
            font-size: 1.05rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 2px;
        }

        .sobre-metric-item span {
            font-size: 0.78rem;
            color: #94a3b8;
        }

        /* ---------- Blocos Notion / Case Acadêmico ---------- */
        .secao-academica {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            margin-bottom: 24px;
        }

        .secao-header {
            margin-bottom: 18px;
        }

        .secao-kicker {
            display: block;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            margin-bottom: 4px;
        }

        .secao-academica h3 {
            color: #0f172a;
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            margin: 0 0 8px 0;
        }

        .secao-lead {
            color: #475569;
            font-size: 0.94rem;
            line-height: 1.6;
            margin: 0;
        }

        /* ---------- Grid 2x2 Limpo (RF-02 & RF-03) ---------- */
        .grid-2col {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-top: 18px;
        }

        .clean-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .clean-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .clean-card-icon {
            font-size: 1.35rem;
            margin-bottom: 10px;
            display: inline-block;
        }

        .clean-card h4 {
            color: #0f172a;
            font-size: 0.98rem;
            font-weight: 700;
            margin: 0 0 6px 0;
        }

        .clean-card p {
            color: #475569;
            font-size: 0.87rem;
            line-height: 1.55;
            margin: 0;
        }

        .pilar-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }

        .pilar-link {
            font-size: 0.8rem;
            font-weight: 600;
            color: #0f172a;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .pilar-link:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        /* ---------- Tabela Minimalista de Identificação (RF-04) ---------- */
        .ficha-academica {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            margin-top: 18px;
        }

        .ficha-academica-titulo {
            padding: 14px 18px;
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0f172a;
            border-bottom: 1px solid #e2e8f0;
            background: #f1f5f9;
        }

        .ficha-tabela {
            width: 100%;
            border-collapse: collapse;
        }

        .ficha-tabela tr:not(:last-child) td {
            border-bottom: 1px solid #e2e8f0;
        }

        .ficha-tabela td {
            padding: 12px 18px;
            font-size: 0.89rem;
            line-height: 1.5;
            vertical-align: top;
        }

        .ficha-tabela td:first-child {
            width: 34%;
            font-weight: 700;
            color: #334155;
        }

        .ficha-tabela td:last-child {
            color: #0f172a;
        }

        .ficha-tabela code {
            background: #e2e8f0;
            color: #0f172a;
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 0.82rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }

        .ficha-rodape {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
        }

        .ficha-rodape-nota {
            font-size: 0.83rem;
            color: #64748b;
        }

        .link-relatorio {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.88rem;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .link-relatorio:hover {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        /* ---------- Responsividade ---------- */
        @media (max-width: 640px) {
            .sobre-hero {
                padding: 26px 20px 22px;
            }
            .sobre-hero h2 {
                font-size: 1.5rem;
            }
            .sobre-metrics {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }
            .secao-academica {
                padding: 22px 18px;
            }
            .grid-2col {
                grid-template-columns: 1fr;
            }
            .ficha-tabela td {
                display: block;
                width: 100% !important;
                padding: 8px 14px;
            }
            .ficha-tabela td:first-child {
                padding-bottom: 2px;
                border-bottom: none !important;
                font-size: 0.8rem;
                color: #64748b;
            }
            .ficha-tabela td:last-child {
                padding-top: 0;
                padding-bottom: 12px;
            }
        }
    </style>
</head>
<body>

    <div class="container container-estreito">
        <?php include 'header.php'; ?>

        <!-- RF-01: Cabeçalho Executivo -->
        <section class="sobre-hero">
            <span class="sobre-badge">FAISP • Prática de Pesquisa III</span>
            <h2>PoupApp: Educação Financeira na Transição para a Vida Adulta</h2>
            <p class="sobre-hero-desc">
                Plataforma web acadêmica desenvolvida para apoiar estudantes do Ensino Médio na construção de autonomia financeira, combinando planejamento de metas, matemática aplicada, consumo consciente e prática empreendedora antes do ingresso no mercado de trabalho.
            </p>

            <div class="sobre-metrics">
                <div class="sobre-metric-item">
                    <strong>7 Módulos</strong>
                    <span>Ecossistema integrado</span>
                </div>
                <div class="sobre-metric-item">
                    <strong>5 Tabelas SQL</strong>
                    <span>Persistência relacional</span>
                </div>
                <div class="sobre-metric-item">
                    <strong>64 Testes CLI</strong>
                    <span>Conformidade QA 100%</span>
                </div>
                <div class="sobre-metric-item">
                    <strong>100% BNCC</strong>
                    <span>Alinhamento curricular</span>
                </div>
            </div>
        </section>

        <!-- RF-02: Alinhamento Pedagógico à BNCC em Grid 2x2 -->
        <section class="secao-academica">
            <div class="secao-header">
                <span class="secao-kicker">Base Nacional Comum Curricular</span>
                <h3>Alinhamento Pedagógico (BNCC)</h3>
                <p class="secao-lead">
                    A Educação Financeira integra os Temas Contemporâneos Transversais obrigatórios do Ensino Médio, articulando Matemática e Ciências Humanas e Sociais Aplicadas em quatro competências centrais:
                </p>
            </div>

            <div class="grid-2col">
                <article class="clean-card">
                    <div>
                        <span class="clean-card-icon">🎯</span>
                        <h4>Planejamento &amp; Autonomia</h4>
                        <p>Elaboração de orçamento pessoal, definição de metas com prazos claros e aplicação prática da Regra 50-30-20.</p>
                    </div>
                </article>

                <article class="clean-card">
                    <div>
                        <span class="clean-card-icon">🛒</span>
                        <h4>Consumo Consciente</h4>
                        <p>Distinção objetiva entre necessidade essencial e desejo imediato, prevenindo compras por impulso e endividamento precoce.</p>
                    </div>
                </article>

                <article class="clean-card">
                    <div>
                        <span class="clean-card-icon">📈</span>
                        <h4>Matemática Financeira Aplicada</h4>
                        <p>Compreensão prática de juros compostos, impacto da inflação, referência da Taxa Selic e uso responsável do crédito.</p>
                    </div>
                </article>

                <article class="clean-card">
                    <div>
                        <span class="clean-card-icon">💼</span>
                        <h4>Empreendedorismo Jovem (Itinerários Formativos)</h4>
                        <p>Vitrine escolar de iniciativas estudantis, formação de preço de venda e regra 50/50 entre capital de giro e reinvestimento.</p>
                    </div>
                </article>
            </div>
        </section>

        <!-- RF-03: Pilares Metodológicos & Mapa Navegável -->
        <section class="secao-academica">
            <div class="secao-header">
                <span class="secao-kicker">Metodologia &amp; Navegação</span>
                <h3>Pilares Metodológicos da Plataforma</h3>
                <p class="secao-lead">
                    Cada frente pedagógica do PoupApp está conectada diretamente a módulos interativos voltados à rotina real do estudante:
                </p>
            </div>

            <div class="grid-2col">
                <article class="clean-card">
                    <div>
                        <h4>1. Gamificação Ativa</h4>
                        <p>Progressão por pontos de experiência (XP), patentes de evolução e comparação saudável de desempenho entre colegas.</p>
                    </div>
                    <div class="pilar-links">
                        <a href="quizzes.php" class="pilar-link">Quizzes →</a>
                        <a href="ranking.php" class="pilar-link">Ranking da Turma →</a>
                    </div>
                </article>

                <article class="clean-card">
                    <div>
                        <h4>2. Microlearning Editorial</h4>
                        <p>Pílulas objetivas de leitura rápida (2 a 4 minutos) sobre finanças pessoais, armadilhas de consumo e desafios práticos.</p>
                    </div>
                    <div class="pilar-links">
                        <a href="dicas.php" class="pilar-link">Dicas Financeiras →</a>
                    </div>
                </article>

                <article class="clean-card">
                    <div>
                        <h4>3. Simulação Prática</h4>
                        <p>Projeção de juros compostos no tempo, divisão 50-30-20 e acompanhamento de metas financeiras com extrato de aportes.</p>
                    </div>
                    <div class="pilar-links">
                        <a href="simulador.php" class="pilar-link">Simulador do Futuro →</a>
                        <a href="metas.php" class="pilar-link">Minhas Metas →</a>
                    </div>
                </article>

                <article class="clean-card">
                    <div>
                        <h4>4. Laboratório Empreendedor</h4>
                        <p>Espaço para divulgação de projetos estudantis e calculadora de margem de lucro com divisão de reinvestimento.</p>
                    </div>
                    <div class="pilar-links">
                        <a href="negocios.php" class="pilar-link">Meu Negócio →</a>
                    </div>
                </article>
            </div>
        </section>

        <!-- RF-04: Arquitetura, QA e Ficha de Identificação Acadêmica -->
        <section class="secao-academica">
            <div class="secao-header">
                <span class="secao-kicker">Engenharia de Software &amp; Avaliação Docente</span>
                <h3>Arquitetura, QA e Identificação Acadêmica</h3>
                <p class="secao-lead">
                    Especificação técnica e registro institucional do projeto desenvolvido para avaliação universitária em ambiente web padrão.
                </p>
            </div>

            <div class="ficha-academica">
                <div class="ficha-academica-titulo">Ficha de Identificação Acadêmica</div>
                <table class="ficha-tabela">
                    <tr>
                        <td>Instituição</td>
                        <td>FAISP - Faculdade Interativa de São Paulo</td>
                    </tr>
                    <tr>
                        <td>Disciplina</td>
                        <td>Prática de Pesquisa III</td>
                    </tr>
                    <tr>
                        <td>Professor Responsável</td>
                        <td>Fernando Silva</td>
                    </tr>
                    <tr>
                        <td>Projeto</td>
                        <td>PoupApp — Plataforma Web de Educação Financeira</td>
                    </tr>
                    <tr>
                        <td>Público-Alvo</td>
                        <td>Estudantes do Ensino Médio (1º, 2º e 3º anos)</td>
                    </tr>
                    <tr>
                        <td>Arquitetura &amp; Banco</td>
                        <td>PHP 8 (PDO), MySQL/MariaDB (5 tabelas com auto-migração e <code>database/poupapp.sql</code>), CSS3 Responsivo e JS Vanilla</td>
                    </tr>
                    <tr>
                        <td>Segurança</td>
                        <td>Criptografia <code>password_hash(BCRYPT)</code>, PDO Prepared Statements contra SQL Injection e sanitização XSS (<code>htmlspecialchars</code>)</td>
                    </tr>
                    <tr>
                        <td>Garantia de Qualidade (QA)</td>
                        <td>Suíte CLI <code>php tests/test_runner.php</code> com 64 verificações automatizadas (sintaxe, gamificação, matemática financeira, segurança e empreendedorismo)</td>
                    </tr>
                </table>
            </div>

            <div class="ficha-rodape">
                <span class="ficha-rodape-nota">Documento institucional consolidado para acompanhamento docente.</span>
                <a href="relatorio.php" class="link-relatorio">Ver Relatório / Certificado Acadêmico →</a>
            </div>
        </section>

    </div>

</body>
</html>
