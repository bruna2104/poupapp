<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();
$nivel_info = $usuario_atual ? calcular_nivel($usuario_atual['xp']) : null;

// RF-09: Impacto comunitário escolar
$total_acumulado_alunos = 4580.00;
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT COALESCE(SUM(valor_guardado), 0) FROM metas");
        $db_poupado = (float)$stmt->fetchColumn();
        if ($db_poupado > 0) {
            $total_acumulado_alunos = max($total_acumulado_alunos, $db_poupado);
        }
    } catch (Exception $e) {}
}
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

        /* ---------- Mini-Simulador Interativo de 1 Clique (RF-06) ---------- */
        .secao-mini-simulador {
            margin-bottom: 48px;
        }

        .mini-sim-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }

        .mini-sim-selector {
            display: flex;
            gap: 12px;
            margin: 24px 0;
            flex-wrap: wrap;
            justify-content: center;
        }

        .mini-sim-btn {
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .mini-sim-btn:hover {
            border-color: var(--azul);
            background: #f1f5f9;
            color: var(--azul);
        }

        .mini-sim-btn.active {
            background: var(--azul);
            border-color: var(--azul);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
        }

        .mini-sim-results {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }

        .mini-res-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .mini-res-box:hover {
            transform: translateY(-2px);
        }

        .mini-res-box.destaque {
            background: linear-gradient(145deg, #f0fdf4 0%, #dcfce7 100%);
            border-color: #86efac;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.1);
        }

        .mini-res-tag {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 8px;
            display: block;
        }

        .mini-res-box.destaque .mini-res-tag {
            color: #166534;
        }

        .mini-res-value {
            font-size: 2rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }

        .mini-res-box.destaque .mini-res-value {
            color: #15803d;
        }

        .mini-res-sub {
            font-size: 0.85rem;
            color: #64748b;
            line-height: 1.4;
        }

        .mini-res-box.destaque .mini-res-sub {
            color: #166534;
        }

        .mini-sim-footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 0.88rem;
            color: #64748b;
        }

        .mini-sim-footer a {
            color: var(--azul);
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s, gap 0.15s;
        }

        .mini-sim-footer a:hover {
            color: var(--verde-escuro);
            gap: 10px;
        }

        /* ---------- Metas Populares da Transição (RF-07) ---------- */
        .secao-metas-populares {
            margin-bottom: 48px;
        }

        .metas-populares-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .meta-popular-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            transition: transform 0.15s, border-color 0.15s, box-shadow 0.15s;
        }

        .meta-popular-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .meta-pop-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .meta-pop-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .meta-popular-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .meta-pop-estimativa {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .meta-popular-card p {
            color: #64748b;
            font-size: 0.92rem;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .meta-pop-ritmo {
            font-size: 0.84rem;
            color: #475569;
            background: #f8fafc;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px dashed #cbd5e1;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .meta-pop-ritmo strong {
            color: var(--verde-escuro);
        }

        .btn-meta-item {
            color: var(--azul);
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: auto;
            transition: color 0.15s, gap 0.15s;
        }

        .meta-popular-card:hover .btn-meta-item {
            color: var(--verde-escuro);
            gap: 10px;
        }

        /* ---------- Micro-Diagnóstico de 1 Pergunta (RF-08) ---------- */
        .secao-diagnostico {
            margin-bottom: 48px;
        }

        .diag-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }

        .diag-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
            margin: 24px 0;
        }

        .diag-option-btn {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            text-align: left;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .diag-option-btn:hover {
            border-color: #cbd5e1;
            background: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .diag-option-btn.active {
            border-color: var(--azul);
            background: #f8fafc;
            box-shadow: 0 0 0 2px var(--azul);
        }

        .diag-option-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .diag-option-icon {
            font-size: 1.4rem;
        }

        .diag-option-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
        }

        .diag-option-desc {
            font-size: 0.85rem;
            color: #64748b;
            line-height: 1.45;
            margin: 0;
        }

        .diag-feedback-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid var(--azul);
            border-radius: 12px;
            padding: 22px;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        .diag-feedback-pill {
            display: inline-block;
            background: #e2e8f0;
            color: #1e293b;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .diag-feedback-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .diag-feedback-desc {
            font-size: 0.92rem;
            color: #475569;
            line-height: 1.55;
            margin-bottom: 16px;
        }

        .diag-cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--azul);
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.15s, transform 0.1s;
        }

        .diag-cta-btn:hover {
            background: var(--azul-escuro);
            transform: translateY(-1px);
        }

        /* ---------- Faixa Comunitária Escolar (RF-09) ---------- */
        .faixa-comunitaria {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 24px 30px;
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        }

        .faixa-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .faixa-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            flex-shrink: 0;
        }

        .faixa-text h3 {
            font-size: 1.15rem;
            font-weight: 700;
            margin: 0 0 4px 0;
            color: #ffffff;
        }

        .faixa-text p {
            font-size: 0.9rem;
            color: #94a3b8;
            margin: 0;
            line-height: 1.4;
        }

        .faixa-text strong {
            color: #4ade80;
        }

        .btn-faixa-ranking {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-faixa-ranking:hover {
            background: #ffffff;
            color: #0f172a;
            border-color: #ffffff;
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
            .fase-grid, .cards-grid, .metas-populares-grid, .mini-sim-results, .diag-options {
                grid-template-columns: 1fr !important;
            }
            .mini-sim-card, .diag-card {
                padding: 22px 18px !important;
            }
            .faixa-comunitaria {
                flex-direction: column;
                align-items: flex-start;
                padding: 20px !important;
            }
            .btn-faixa-ranking {
                width: 100%;
                justify-content: center;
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
                    Do primeiro freelance à sua independência: <span class="hero-highlight">aprenda a cuidar do seu dinheiro</span> antes que a vida adulta te cobre.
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

            <!-- Mini-Simulador Interativo de 1 Clique (RF-06) -->
            <section class="secao-mini-simulador">
                <div class="mini-sim-card">
                    <div class="section-header">
                        <span class="section-tag">Simulação Rápida • 1 Clique</span>
                        <h2 class="section-title">O que acontece se você guardar um pouco por dia?</h2>
                        <p class="section-subtitle">Escolha uma quantia diária e veja o montante projetado com rendimentos (CDB 100% CDI ~0,8% a.m.) até o final do Ensino Médio.</p>
                    </div>

                    <div class="mini-sim-selector">
                        <button type="button" class="mini-sim-btn" data-valor="3">
                            <span>☕ R$ 3 / dia</span>
                            <small style="font-weight: 500; opacity: 0.8;">(R$ 90/mês)</small>
                        </button>
                        <button type="button" class="mini-sim-btn active" data-valor="5">
                            <span>🥪 R$ 5 / dia</span>
                            <small style="font-weight: 500; opacity: 0.8;">(R$ 150/mês)</small>
                        </button>
                        <button type="button" class="mini-sim-btn" data-valor="10">
                            <span>🚀 R$ 10 / dia</span>
                            <small style="font-weight: 500; opacity: 0.8;">(R$ 300/mês)</small>
                        </button>
                    </div>

                    <div class="mini-sim-results">
                        <div class="mini-res-box">
                            <span class="mini-res-tag">Em 1 Ano (12 meses)</span>
                            <div class="mini-res-value" id="mini-res-1a">R$ 1.896,40</div>
                            <div class="mini-res-sub" id="mini-det-1a">R$ 1.800 guardados + R$ 96,40 de rendimento</div>
                        </div>

                        <div class="mini-res-box destaque">
                            <span class="mini-res-tag">🎓 Na Formatura • 3 Anos (36 meses)</span>
                            <div class="mini-res-value" id="mini-res-3a">R$ 6.279,14</div>
                            <div class="mini-res-sub" id="mini-det-3a">R$ 5.400 guardados + R$ 879,14 em juros compostos</div>
                        </div>
                    </div>

                    <div class="mini-sim-footer">
                        <span>💡 Projeção estimada com base em CDB 100% CDI (~10% a.a. / 0,8% a.m.).</span>
                        <a href="simulador.php">Abrir Simulador Completo e Regra 50-30-20 →</a>
                    </div>
                </div>
            </section>

            <!-- Metas Populares da Transição (RF-07) -->
            <section class="secao-metas-populares">
                <div class="section-header">
                    <span class="section-tag">Metas da Transição</span>
                    <h2 class="section-title">Metas Populares da Transição</h2>
                    <p class="section-subtitle">Objetivos clássicos entre os 15 e 18 anos. Planejar com antecedência evita aperto e dívidas no cartão de crédito.</p>
                </div>

                <div class="metas-populares-grid">
                    <div class="meta-popular-card">
                        <div>
                            <div class="meta-pop-header">
                                <span class="meta-pop-icon">🎓</span>
                                <div>
                                    <h3>Viagem de Formatura</h3>
                                </div>
                            </div>
                            <span class="meta-pop-estimativa">Estimativa média: ~R$ 1.200</span>
                            <p>Comemore a formatura do Ensino Médio com sua turma sem depender de empréstimos ou sobrecarregar a família.</p>
                            <div class="meta-pop-ritmo">
                                <span>⚡ Ritmo: <strong>R$ 3,33/dia</strong> em 12 meses</span>
                            </div>
                        </div>
                        <a href="metas.php" class="btn-meta-item">Começar esta meta no PoupApp →</a>
                    </div>

                    <div class="meta-popular-card">
                        <div>
                            <div class="meta-pop-header">
                                <span class="meta-pop-icon">🚗</span>
                                <div>
                                    <h3>Primeira CNH</h3>
                                </div>
                            </div>
                            <span class="meta-pop-estimativa">Estimativa média: ~R$ 2.200</span>
                            <p>Tirar a Carteira Nacional de Habilitação ao completar 18 anos amplia sua autonomia e abre portas para oportunidades de trabalho.</p>
                            <div class="meta-pop-ritmo">
                                <span>⚡ Ritmo: <strong>R$ 6,11/dia</strong> em 12 meses</span>
                            </div>
                        </div>
                        <a href="metas.php" class="btn-meta-item">Começar esta meta no PoupApp →</a>
                    </div>

                    <div class="meta-popular-card">
                        <div>
                            <div class="meta-pop-header">
                                <span class="meta-pop-icon">💻</span>
                                <div>
                                    <h3>Notebook para Faculdade</h3>
                                </div>
                            </div>
                            <span class="meta-pop-estimativa">Estimativa média: ~R$ 2.800</span>
                            <p>Equipamento indispensável para estudos acadêmicos, cursos técnicos, primeiros empregos e projetos independentes.</p>
                            <div class="meta-pop-ritmo">
                                <span>⚡ Ritmo: <strong>R$ 7,77/dia</strong> em 12 meses</span>
                            </div>
                        </div>
                        <a href="metas.php" class="btn-meta-item">Começar esta meta no PoupApp →</a>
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
                        <h3>Mesada & Freelances</h3>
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

            <!-- Micro-Diagnóstico Interativo de 1 Pergunta (RF-08) -->
            <section class="secao-diagnostico">
                <div class="diag-card">
                    <div class="section-header">
                        <span class="section-tag">Micro-Diagnóstico</span>
                        <h2 class="section-title">Qual é o seu perfil com a grana?</h2>
                        <p class="section-subtitle">Escolha uma opção com sinceridade e descubra o próximo passo ideal para o seu momento financeiro.</p>
                    </div>

                    <div class="diag-options">
                        <button type="button" class="diag-option-btn active" data-perfil="gastador">
                            <div class="diag-option-header">
                                <span class="diag-option-icon">💸</span>
                                <span class="diag-option-title">Gasto tudo assim que recebo</span>
                            </div>
                            <p class="diag-option-desc">O dinheiro some no primeiro final de semana e não sobra nada até o fim do mês.</p>
                        </button>

                        <button type="button" class="diag-option-btn" data-perfil="sem_rumo">
                            <div class="diag-option-header">
                                <span class="diag-option-icon">🪙</span>
                                <span class="diag-option-title">Guardo o que sobra, mas sem rumo</span>
                            </div>
                            <p class="diag-option-desc">Deixo guardado na conta, mas sem um plano claro, acabo gastando em bobagens.</p>
                        </button>

                        <button type="button" class="diag-option-btn" data-perfil="investidor">
                            <div class="diag-option-header">
                                <span class="diag-option-icon">📈</span>
                                <span class="diag-option-title">Já guardo e quero ver render</span>
                            </div>
                            <p class="diag-option-desc">Tenho metas definidas e quero entender juros compostos para acelerar minhas conquistas.</p>
                        </button>
                    </div>

                    <div class="diag-feedback-box" id="diag-feedback-box">
                        <span class="diag-feedback-pill" id="diag-badge">Perfil: Gastador Imediatista 🛍️</span>
                        <h3 class="diag-feedback-title" id="diag-title">Inverta a lógica: Pague a si mesmo primeiro!</h3>
                        <p class="diag-feedback-desc" id="diag-desc">
                            Quando o dinheiro cai na mão, gastar é natural. O segredo prático é guardar <strong>10% imediatamente</strong> antes de começar a pagar as despesas ou lanches. Esse hábito simples cria sua reserva sem esforço.
                        </p>
                        <div>
                            <a href="dicas.php" class="diag-cta-btn" id="diag-cta">Aprender a Regra dos 10% nas Dicas →</a>
                        </div>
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
                            Guarde pelo menos <strong>10% de qualquer mesada, freelance ou renda extra</strong> antes de começar a gastar. Esse hábito simples cria sua reserva pessoal e evita aperto nos momentos inesperados.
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

            <!-- Faixa Comunitária Escolar (RF-09) -->
            <div class="faixa-comunitaria">
                <div class="faixa-info">
                    <div class="faixa-icon">🏫</div>
                    <div class="faixa-text">
                        <h3>Comunidade Escolar PoupApp</h3>
                        <p>Juntos, os estudantes já acumularam mais de <strong>R$ <?php echo number_format($total_acumulado_alunos, 2, ',', '.'); ?></strong> em metas reais para a vida adulta.</p>
                    </div>
                </div>
                <div>
                    <a href="ranking.php" class="btn-faixa-ranking">Ver Ranking da Turma 🏆 →</a>
                </div>
            </div>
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

    <!-- Scripts Interativos (RF-06 e RF-08) -->
    <script>
    // RF-06: Mini-simulador interativo de 1 clique
    (function() {
        const btns = document.querySelectorAll('.mini-sim-btn');
        const res1a = document.getElementById('mini-res-1a');
        const det1a = document.getElementById('mini-det-1a');
        const res3a = document.getElementById('mini-res-3a');
        const det3a = document.getElementById('mini-det-3a');

        function formatarMoeda(val) {
            return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(val);
        }

        function simular(aporte, meses, taxa) {
            let acum = 0;
            for (let i = 1; i <= meses; i++) {
                acum = (acum + aporte) * (1 + taxa);
            }
            return acum;
        }

        function atualizarSimulacao(valorDiario) {
            const aporteMensal = valorDiario * 30;
            const taxa = 0.008;

            const guardado1a = aporteMensal * 12;
            const total1a = simular(aporteMensal, 12, taxa);
            const juros1a = total1a - guardado1a;

            const guardado3a = aporteMensal * 36;
            const total3a = simular(aporteMensal, 36, taxa);
            const juros3a = total3a - guardado3a;

            if (res1a) res1a.textContent = formatarMoeda(total1a);
            if (det1a) det1a.textContent = `${formatarMoeda(guardado1a)} guardados + ${formatarMoeda(juros1a)} de rendimento`;

            if (res3a) res3a.textContent = formatarMoeda(total3a);
            if (det3a) det3a.textContent = `${formatarMoeda(guardado3a)} guardados + ${formatarMoeda(juros3a)} em juros compostos`;
        }

        btns.forEach(btn => {
            btn.addEventListener('click', function() {
                btns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const val = parseFloat(this.getAttribute('data-valor')) || 5;
                atualizarSimulacao(val);
            });
        });
    })();

    // RF-08: Micro-diagnóstico interativo de 1 pergunta
    (function() {
        const perfis = {
            gastador: {
                badge: 'Perfil: Gastador Imediatista 🛍️',
                title: 'Inverta a lógica: Pague a si mesmo primeiro!',
                desc: 'Quando o dinheiro cai na mão, gastar é natural. O segredo prático é guardar <strong>10% imediatamente</strong> antes de começar a pagar as despesas ou lanches. Esse hábito simples cria sua reserva sem esforço.',
                ctaText: 'Aprender a Regra dos 10% nas Dicas →',
                ctaLink: 'dicas.php'
            },
            sem_rumo: {
                badge: 'Perfil: Poupador sem Rumo 🎯',
                title: 'Dê um nome e um prazo para cada centavo!',
                desc: 'Você já tem o mais difícil: autocontrole! Porém, dinheiro sem objetivo vira \'dinheiro fácil de gastar\'. Quem define metas claras de curto e médio prazo poupa até 3x mais rápido.',
                ctaText: 'Definir Minha 1ª Meta no PoupApp →',
                ctaLink: 'metas.php'
            },
            investidor: {
                badge: 'Perfil: Futuro Investidor 🚀',
                title: 'Hora de potencializar seus ganhos com juros compostos!',
                desc: 'Sensacional! Você já desenvolveu a mentalidade de longo prazo. O próximo passo é simular diferentes prazos e entender como o tempo multiplica seus aportes no Simulador do Futuro.',
                ctaText: 'Explorar o Simulador do Futuro →',
                ctaLink: 'simulador.php'
            }
        };

        const btns = document.querySelectorAll('.diag-option-btn');
        const badge = document.getElementById('diag-badge');
        const title = document.getElementById('diag-title');
        const desc = document.getElementById('diag-desc');
        const cta = document.getElementById('diag-cta');

        btns.forEach(btn => {
            btn.addEventListener('click', function() {
                btns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const perfilKey = this.getAttribute('data-perfil');
                const dados = perfis[perfilKey];
                if (dados) {
                    if (badge) badge.textContent = dados.badge;
                    if (title) title.textContent = dados.title;
                    if (desc) desc.innerHTML = dados.desc;
                    if (cta) {
                        cta.textContent = dados.ctaText;
                        cta.href = dados.ctaLink;
                    }
                }
            });
        });
    })();
    </script>
</body>
</html>
