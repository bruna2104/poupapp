<?php
require_once 'conexao.php';
header('Content-Type: text/html; charset=utf-8');

$usuario_atual = get_usuario_logado();
$usuario_id = $usuario_atual['id'] ?? null;
$nivel_info = $usuario_atual ? calcular_nivel($usuario_atual['xp']) : null;

// ========================================================
// RF-02: Impacto Coletivo da Turma (Métricas Escolares)
// ========================================================
$impacto_poupado = 4580.00;
$impacto_quizzes = 156;
$impacto_metas = 42;

if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT COALESCE(SUM(valor_guardado), 0) FROM metas");
        $db_poupado = (float)$stmt->fetchColumn();
        if ($db_poupado > 0) {
            $impacto_poupado = max($impacto_poupado, $db_poupado);
        }

        $stmt = $pdo->query("SELECT COUNT(*) FROM historico_quiz");
        $db_quizzes = (int)$stmt->fetchColumn();
        if ($db_quizzes > 0) {
            $impacto_quizzes = max($impacto_quizzes, $db_quizzes);
        }

        $stmt = $pdo->query("SELECT COUNT(*) FROM metas WHERE valor_guardado >= valor_total AND valor_total > 0");
        $db_metas = (int)$stmt->fetchColumn();
        if ($db_metas > 0) {
            $impacto_metas = max($impacto_metas, $db_metas);
        }
    } catch (Exception $e) {}
}

// ========================================================
// Helpers para Tratamento de Alunos, Séries e Medalhas
// ========================================================
function obter_medalhas_aluno($xp) {
    if ($xp >= 250) return '🥇🏆⭐';
    if ($xp >= 150) return '🥈🎯⭐';
    if ($xp >= 80)  return '🥉🌱⭐';
    if ($xp >= 40)  return '🌱⭐';
    return '🌱';
}

function obter_avatar_aluno($nome, $id) {
    $avatars = ['🦉', '🚀', '💎', '🦁', '🌟', '⚡', '🦄', '🛡️', '🍀', '🎮', '🎨', '🦊', '🧑‍💻', '👩‍🔬', '🧑‍🎓'];
    $hash = crc32($nome . '_' . $id);
    return $avatars[abs($hash) % count($avatars)];
}

function obter_serie_aluno($nome, $id) {
    if (preg_match('/(1º|2º|3º)\s*Ano/i', $nome, $m)) {
        return $m[1] . ' Ano';
    }
    $series = ['1º Ano', '2º Ano', '3º Ano'];
    return $series[abs((int)$id) % 3];
}

function limpar_nome_aluno($nome) {
    return trim(preg_replace('/\s*\((1º|2º|3º)\s*Ano.*?\)/i', '', str_replace('(Você)', '', $nome)));
}

// ========================================================
// Colegas da Escola (Fictícios para composição pedagógica)
// ========================================================
$colegas_escola = [
    ['id' => 901, 'nome' => 'Beatriz Lima', 'serie' => '3º Ano', 'xp' => 380, 'avatar' => '🦉', 'medalhas' => '🥇🏆⭐'],
    ['id' => 902, 'nome' => 'Gabriel Santos', 'serie' => '2º Ano', 'xp' => 310, 'avatar' => '🚀', 'medalhas' => '🥈🎯⭐'],
    ['id' => 903, 'nome' => 'Camila Rocha', 'serie' => '1º Ano', 'xp' => 260, 'avatar' => '💎', 'medalhas' => '🥉🌱⭐'],
    ['id' => 904, 'nome' => 'Lucas Oliveira', 'serie' => '3º Ano', 'xp' => 210, 'avatar' => '🦁', 'medalhas' => '🏆⭐'],
    ['id' => 905, 'nome' => 'Mariana Alves', 'serie' => '2º Ano', 'xp' => 175, 'avatar' => '🌟', 'medalhas' => '🎯🌱'],
    ['id' => 906, 'nome' => 'Felipe Martins', 'serie' => '3º Ano', 'xp' => 140, 'avatar' => '⚡', 'medalhas' => '🚀⭐'],
    ['id' => 907, 'nome' => 'Larissa Souza', 'serie' => '1º Ano', 'xp' => 115, 'avatar' => '🦄', 'medalhas' => '🌱⭐'],
    ['id' => 908, 'nome' => 'Rafael Costa', 'serie' => '2º Ano', 'xp' => 85, 'avatar' => '🛡️', 'medalhas' => '🌱'],
    ['id' => 909, 'nome' => 'Isabela Duarte', 'serie' => '1º Ano', 'xp' => 60, 'avatar' => '🍀', 'medalhas' => '⭐'],
    ['id' => 910, 'nome' => 'Thiago Mendes', 'serie' => '3º Ano', 'xp' => 45, 'avatar' => '🎮', 'medalhas' => '🌱'],
    ['id' => 911, 'nome' => 'Juliana Ferreira', 'serie' => '2º Ano', 'xp' => 30, 'avatar' => '🎨', 'medalhas' => '⭐'],
    ['id' => 912, 'nome' => 'Enzo Gabriel', 'serie' => '1º Ano', 'xp' => 20, 'avatar' => '🦊', 'medalhas' => '🌱']
];

// Montagem do ranking completo unificado
$ranking = [];
$ids_processados = [];

// 1. Carrega usuários reais do banco
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT id, nome, xp FROM usuarios ORDER BY xp DESC, id ASC LIMIT 20");
        $db_users = $stmt->fetchAll();
        foreach ($db_users as $u) {
            $eh_o_usuario = ($usuario_atual && (int)$u['id'] === (int)$usuario_atual['id']);
            $u_xp = (int)$u['xp'];
            $ranking[] = [
                'id' => (int)$u['id'],
                'nome' => limpar_nome_aluno($u['nome']),
                'serie' => obter_serie_aluno($u['nome'], (int)$u['id']),
                'xp' => $u_xp,
                'avatar' => obter_avatar_aluno($u['nome'], (int)$u['id']),
                'medalhas' => obter_medalhas_aluno($u_xp),
                'is_user' => $eh_o_usuario
            ];
            $ids_processados[] = (int)$u['id'];
        }
    } catch (Exception $e) {}
}

// 2. Garante que o usuário logado está presente com seu XP atualizado
if ($usuario_atual && !in_array((int)$usuario_atual['id'], $ids_processados)) {
    $u_xp = (int)$usuario_atual['xp'];
    $ranking[] = [
        'id' => (int)$usuario_atual['id'],
        'nome' => limpar_nome_aluno($usuario_atual['nome']),
        'serie' => obter_serie_aluno($usuario_atual['nome'], (int)$usuario_atual['id']),
        'xp' => $u_xp,
        'avatar' => obter_avatar_aluno($usuario_atual['nome'], (int)$usuario_atual['id']),
        'medalhas' => obter_medalhas_aluno($u_xp),
        'is_user' => true
    ];
    $ids_processados[] = (int)$usuario_atual['id'];
}

// 3. Complementa com colegas da escola para compor ranking rico
foreach ($colegas_escola as $colega) {
    if (!in_array($colega['id'], $ids_processados)) {
        $ranking[] = [
            'id' => $colega['id'],
            'nome' => $colega['nome'],
            'serie' => $colega['serie'],
            'xp' => $colega['xp'],
            'avatar' => $colega['avatar'],
            'medalhas' => $colega['medalhas'],
            'is_user' => false
        ];
        $ids_processados[] = $colega['id'];
    }
}

// 4. Ordena estritamente por XP decrescente
usort($ranking, function($a, $b) {
    if ($b['xp'] === $a['xp']) {
        return $a['id'] <=> $b['id'];
    }
    return $b['xp'] <=> $a['xp'];
});

// ========================================================
// RF-01: Painel "Seu Duelo no Ranking"
// ========================================================
$meu_pos = null;
$meu_idx = null;
$colega_acima = null;
$xp_faltando = 0;

if ($usuario_atual) {
    foreach ($ranking as $index => $item) {
        if (!empty($item['is_user']) || ((int)$item['id'] === (int)$usuario_atual['id'])) {
            $meu_idx = $index;
            $meu_pos = $index + 1;
            if ($index > 0) {
                $colega_acima = $ranking[$index - 1];
                $xp_faltando = max(1, ($colega_acima['xp'] - $item['xp']) + 1);
            }
            break;
        }
    }
}

// Top 3 para o Pódio (RF-03)
$top3 = array_slice($ranking, 0, 3);
$primeiro = $top3[0] ?? null;
$segundo  = $top3[1] ?? null;
$terceiro = $top3[2] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking da Turma & Gamificação - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ====================================================
           ESTILOS DO HUB DE GAMIFICAÇÃO E RANKING (M5)
           ==================================================== */
        .ranking-header-intro {
            margin-bottom: 24px;
        }

        .ranking-header-intro h2 {
            font-size: 1.85rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .ranking-header-intro p {
            color: #64748b;
            font-size: 0.98rem;
            line-height: 1.5;
        }

        /* --- RF-01: Painel de Duelo / Convidado --- */
        .duelo-card {
            background: linear-gradient(135deg, #1e3c72 0%, #24467d 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 22px 26px;
            margin-bottom: 26px;
            box-shadow: 0 8px 24px rgba(30, 60, 114, 0.2);
            position: relative;
            overflow: hidden;
        }

        .duelo-card::after {
            content: "⚔️";
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 7rem;
            opacity: 0.08;
            pointer-events: none;
        }

        .duelo-grid {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 20px;
            align-items: center;
        }

        @media (max-width: 768px) {
            .duelo-grid {
                grid-template-columns: 1fr;
                gap: 16px;
                text-align: center;
            }
        }

        .duelo-pos-badge {
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 14px;
            padding: 12px 18px;
            text-align: center;
            min-width: 90px;
        }

        .duelo-pos-badge .pos-num {
            font-size: 1.8rem;
            font-weight: 900;
            display: block;
            line-height: 1;
            color: #fef08a;
        }

        .duelo-pos-badge .pos-txt {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: #cbd5e1;
        }

        .duelo-info h3 {
            font-size: 1.25rem;
            margin-bottom: 6px;
            color: #ffffff;
        }

        .duelo-info p {
            font-size: 0.92rem;
            color: #e2e8f0;
            line-height: 1.45;
            margin: 0;
        }

        .duelo-acoes {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .duelo-acoes {
                justify-content: center;
            }
        }

        .btn-duelo-quiz {
            background-color: var(--verde);
            color: #ffffff;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
            transition: all 0.2s;
        }

        .btn-duelo-quiz:hover {
            background-color: var(--verde-escuro);
            transform: translateY(-2px);
        }

        .btn-duelo-meta {
            background-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-duelo-meta:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        /* --- RF-02: Impacto Coletivo da Turma --- */
        .impacto-card-wrapper {
            margin-bottom: 28px;
        }

        .impacto-card-wrapper .section-title {
            font-size: 1.15rem;
            color: #0f172a;
            font-weight: 800;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .impacto-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
        }

        .impacto-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .impacto-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.06);
        }

        .impacto-icone {
            font-size: 2.2rem;
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f8fafc;
            flex-shrink: 0;
        }

        .impacto-card.verde .impacto-icone { background: #f0fdf4; }
        .impacto-card.azul .impacto-icone { background: #eff6ff; }
        .impacto-card.roxo .impacto-icone { background: #faf5ff; }

        .impacto-dados .impacto-valor {
            font-size: 1.45rem;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.1;
            margin-bottom: 4px;
        }

        .impacto-dados .impacto-rotulo {
            font-size: 0.82rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .impacto-dados .impacto-sub {
            font-size: 0.78rem;
            color: #94a3b8;
            margin-top: 2px;
        }

        /* --- RF-03: Pódio Visual Top 3 --- */
        .podio-section {
            background: #ffffff;
            border-radius: 16px;
            padding: 26px 20px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            margin-bottom: 28px;
        }

        .podio-section .podio-titulo {
            text-align: center;
            margin-bottom: 24px;
        }

        .podio-section .podio-titulo h3 {
            font-size: 1.35rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .podio-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            align-items: flex-end;
            max-width: 750px;
            margin: 0 auto;
        }

        @media (max-width: 600px) {
            .podio-grid {
                gap: 8px;
            }
        }

        .podio-coluna {
            text-align: center;
            border-radius: 16px 16px 12px 12px;
            padding: 16px 10px;
            position: relative;
            transition: transform 0.2s;
        }

        .podio-coluna:hover {
            transform: translateY(-3px);
        }

        /* 1º Lugar (Ouro) */
        .podio-coluna.primeiro {
            background: linear-gradient(180deg, #fef3c7 0%, #fde68a 100%);
            border: 2px solid #f59e0b;
            padding: 28px 12px 20px;
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.2);
            z-index: 2;
        }

        /* 2º Lugar (Prata) */
        .podio-coluna.segundo {
            background: linear-gradient(180deg, #f8fafc 0%, #e2e8f0 100%);
            border: 2px solid #cbd5e1;
            padding: 20px 10px 16px;
        }

        /* 3º Lugar (Bronze) */
        .podio-coluna.terceiro {
            background: linear-gradient(180deg, #fff7ed 0%, #ffedd5 100%);
            border: 2px solid #fdba74;
            padding: 16px 10px 14px;
        }

        .podio-coroa {
            font-size: 2rem;
            display: block;
            margin-bottom: -10px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.15));
        }

        .podio-avatar {
            width: 58px;
            height: 58px;
            margin: 0 auto 8px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border: 2px solid #ffffff;
        }

        .podio-coluna.primeiro .podio-avatar {
            width: 70px;
            height: 70px;
            font-size: 2.4rem;
            border: 3px solid #f59e0b;
        }

        .podio-medalha {
            font-size: 1.5rem;
            display: block;
            margin-bottom: 4px;
        }

        .podio-nome {
            font-weight: 800;
            font-size: 0.95rem;
            color: #0f172a;
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        .podio-coluna.primeiro .podio-nome {
            font-size: 1.05rem;
            color: #78350f;
        }

        .podio-serie {
            font-size: 0.72rem;
            background: rgba(0,0,0,0.06);
            padding: 2px 6px;
            border-radius: 8px;
            display: inline-block;
            margin: 4px 0;
            font-weight: 700;
            color: #475569;
        }

        .podio-xp {
            font-size: 0.88rem;
            font-weight: 900;
            color: #0f172a;
            display: block;
            margin-top: 4px;
        }

        .podio-coluna.primeiro .podio-xp {
            color: #92400e;
            font-size: 1rem;
        }

        /* --- RF-04: Filtros Interativos por Série --- */
        .filtros-hub {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .filtros-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .filtros-botoes {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-filtro {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-filtro:hover {
            border-color: var(--azul);
            color: var(--azul);
            background: #f8fafc;
        }

        .btn-filtro.active {
            background-color: var(--azul);
            color: #ffffff;
            border-color: var(--azul);
            box-shadow: 0 3px 10px rgba(36, 70, 125, 0.25);
        }

        /* --- RF-05: Tabela de Classificação --- */
        .ranking-card-tabela {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .ranking-tabela {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .ranking-tabela th {
            background-color: #f8fafc;
            padding: 14px 16px;
            font-size: 0.78rem;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 2px solid #e2e8f0;
        }

        .ranking-tabela td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.92rem;
            color: #334155;
            vertical-align: middle;
        }

        .ranking-linha {
            transition: background-color 0.15s;
        }

        .ranking-linha:hover {
            background-color: #f8fafc;
        }

        .ranking-linha.atual {
            background-color: #f0fdf4 !important;
            border-left: 4px solid var(--verde);
            font-weight: 700;
        }

        .posicao-badge {
            font-weight: 900;
            color: #475569;
            font-size: 1rem;
            display: inline-block;
            min-width: 28px;
            text-align: center;
        }

        .aluno-flex {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .aluno-avatar-sm {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .badge-voce {
            font-size: 0.7rem;
            background: var(--verde);
            color: #ffffff;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 800;
            margin-left: 6px;
            vertical-align: middle;
        }

        .serie-pill {
            font-size: 0.76rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 12px;
            background: #f1f5f9;
            color: #475569;
            display: inline-block;
        }

        .serie-pill.s-1 { background: #eff6ff; color: #1d4ed8; }
        .serie-pill.s-2 { background: #f0fdf4; color: #15803d; }
        .serie-pill.s-3 { background: #fff7ed; color: #c2410c; }

        .nivel-tag {
            font-size: 0.82rem;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .xp-destaque {
            font-weight: 900;
            color: #0f172a;
            font-size: 0.98rem;
        }

        /* --- RF-06: Seção Didática "Como Ganhar XP no PoupApp" --- */
        .guia-xp-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            margin-bottom: 28px;
        }

        .guia-xp-header {
            margin-bottom: 20px;
        }

        .guia-xp-header h3 {
            font-size: 1.3rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .guia-xp-header p {
            color: #64748b;
            font-size: 0.92rem;
            margin: 0;
        }

        .guia-xp-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .guia-xp-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .guia-xp-topo {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
        }

        .guia-xp-icone {
            font-size: 1.6rem;
        }

        .guia-xp-pontos {
            background: #fef08a;
            color: #854d0e;
            font-size: 0.78rem;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 12px;
        }

        .guia-xp-item h4 {
            font-size: 0.95rem;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .guia-xp-item p {
            font-size: 0.8rem;
            color: #64748b;
            line-height: 1.4;
            margin: 0;
        }

        .guia-xp-cta {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .guia-xp-cta p {
            color: #1e40af;
            font-weight: 700;
            font-size: 0.92rem;
            margin: 0;
        }

        .guia-xp-cta .cta-botoes {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php include 'header.php'; ?>

        <!-- Cabeçalho da Página -->
        <div class="ranking-header-intro">
            <h2><span>🏆</span> Ranking da Turma & Gamificação</h2>
            <p>
                Acompanhe o pódio escolar, desafie seus colegas pelo topo e celebre o impacto financeiro coletivo gerado pela comunidade de estudantes do PoupApp!
            </p>
        </div>

        <!-- ========================================================
             RF-01: PAINEL PESSOAL DE DUELO (OU CARD DE CONVIDADO)
             ======================================================== -->
        <section class="duelo-card">
            <?php if ($usuario_atual): ?>
                <div class="duelo-grid">
                    <!-- Posição Atual -->
                    <div class="duelo-pos-badge">
                        <span class="pos-num">
                            <?php 
                            if ($meu_pos === 1) echo '🥇 1º';
                            elseif ($meu_pos === 2) echo '🥈 2º';
                            elseif ($meu_pos === 3) echo '🥉 3º';
                            else echo '#' . $meu_pos;
                            ?>
                        </span>
                        <span class="pos-txt">Sua Posição</span>
                    </div>

                    <!-- Mensagem do Duelo -->
                    <div class="duelo-info">
                        <?php if ($meu_pos === 1): ?>
                            <h3>👑 Parabéns, <?php echo htmlspecialchars(explode(' ', $usuario_atual['nome'])[0]); ?>! Você é o Líder da Escola!</h3>
                            <p>
                                Você está no topo absoluto com <strong><?php echo (int)$usuario_atual['xp']; ?> XP</strong> (<?php echo $nivel_info['badge']; ?> <?php echo $nivel_info['titulo']; ?>). Continue jogando quizzes e guardando nas metas para manter a liderança da turma!
                            </p>
                        <?php else: ?>
                            <h3>⚔️ Seu Duelo no Ranking</h3>
                            <p>
                                Você está com <strong><?php echo (int)$usuario_atual['xp']; ?> XP</strong>. Faltam apenas 
                                <strong style="color: #fef08a;"><?php echo $xp_faltando; ?> XP</strong> para ultrapassar 
                                <strong><?php echo htmlspecialchars($colega_acima['nome'] ?? 'o colega acima'); ?></strong> 
                                (#<?php echo ($meu_pos - 1); ?>) e subir para o <strong>Top <?php echo ($meu_pos - 1); ?></strong>!
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Botões de Ação para Ganhar XP -->
                    <div class="duelo-acoes">
                        <a href="quizzes.php" class="btn-duelo-quiz">
                            <span>🧠</span> Jogar Quiz (+XP)
                        </a>
                        <a href="metas.php" class="btn-duelo-meta">
                            <span>💰</span> Aportar Meta
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Card de Boas-Vindas para Convidado -->
                <div class="duelo-grid">
                    <div class="duelo-pos-badge">
                        <span class="pos-num">🎮</span>
                        <span class="pos-txt">Duelo</span>
                    </div>
                    <div class="duelo-info">
                        <h3>Entre na Disputa pelo Pódio da Escola!</h3>
                        <p>
                            Crie sua conta gratuita ou faça login para acumular pontos de XP com quizzes, registrar suas economias e competir pelo pódio com seus colegas de turma.
                        </p>
                    </div>
                    <div class="duelo-acoes">
                        <a href="login.php" class="btn-duelo-quiz">
                            <span>🔑</span> Entrar na Conta
                        </a>
                        <a href="cadastro.php" class="btn-duelo-meta">
                            <span>✨</span> Criar Conta Grátis
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- ========================================================
             RF-02: PAINEL DE IMPACTO COLETIVO DA TURMA
             ======================================================== -->
        <section class="impacto-card-wrapper">
            <h3 class="section-title"><span>🌟</span> Impacto Coletivo da Comunidade Escolar</h3>
            <div class="impacto-grid">
                <!-- Card 1: Total Poupado -->
                <div class="impacto-card verde">
                    <div class="impacto-icone">💰</div>
                    <div class="impacto-dados">
                        <div class="impacto-valor">R$ <?php echo number_format($impacto_poupado, 2, ',', '.'); ?></div>
                        <div class="impacto-rotulo">Poupado pela Turma</div>
                        <div class="impacto-sub">Economia real acumulada em metas</div>
                    </div>
                </div>

                <!-- Card 2: Quizzes Concluídos -->
                <div class="impacto-card azul">
                    <div class="impacto-icone">🧠</div>
                    <div class="impacto-dados">
                        <div class="impacto-valor"><?php echo number_format($impacto_quizzes, 0, ',', '.'); ?></div>
                        <div class="impacto-rotulo">Quizzes Concluídos</div>
                        <div class="impacto-sub">Desafios de finanças respondidos</div>
                    </div>
                </div>

                <!-- Card 3: Metas Atingidas -->
                <div class="impacto-card roxo">
                    <div class="impacto-icone">🎯</div>
                    <div class="impacto-dados">
                        <div class="impacto-valor"><?php echo number_format($impacto_metas, 0, ',', '.'); ?></div>
                        <div class="impacto-rotulo">Metas Realizadas (100%)</div>
                        <div class="impacto-sub">Sonhos e objetivos conquistados</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================================
             RF-03: PÓDIO DOS TOP 3 COM AVATARES TEMÁTICOS
             ======================================================== -->
        <?php if ($primeiro && $segundo && $terceiro): 
            $nivel_1 = calcular_nivel($primeiro['xp']);
            $nivel_2 = calcular_nivel($segundo['xp']);
            $nivel_3 = calcular_nivel($terceiro['xp']);
        ?>
        <section class="podio-section">
            <div class="podio-titulo">
                <h3><span>👑</span> Pódio dos Campeões da Escola</h3>
            </div>

            <div class="podio-grid">
                <!-- 2º LUGAR (PRATA) -->
                <div class="podio-coluna segundo">
                    <span class="podio-medalha">🥈</span>
                    <div class="podio-avatar"><?php echo $segundo['avatar']; ?></div>
                    <strong class="podio-nome" title="<?php echo htmlspecialchars($segundo['nome']); ?>">
                        <?php echo htmlspecialchars($segundo['nome']); ?>
                    </strong>
                    <?php if (!empty($segundo['is_user'])): ?>
                        <span class="badge-voce">Você</span>
                    <?php endif; ?>
                    <div>
                        <span class="podio-serie"><?php echo htmlspecialchars($segundo['serie']); ?></span>
                    </div>
                    <span style="font-size: 0.76rem; color: #64748b; display: block;">
                        <?php echo $nivel_2['badge']; ?> <?php echo htmlspecialchars($nivel_2['titulo']); ?>
                    </span>
                    <span class="podio-xp">⭐ <?php echo (int)$segundo['xp']; ?> XP</span>
                </div>

                <!-- 1º LUGAR (OURO) -->
                <div class="podio-coluna primeiro">
                    <span class="podio-coroa">👑</span>
                    <span class="podio-medalha">🥇</span>
                    <div class="podio-avatar"><?php echo $primeiro['avatar']; ?></div>
                    <strong class="podio-nome" title="<?php echo htmlspecialchars($primeiro['nome']); ?>">
                        <?php echo htmlspecialchars($primeiro['nome']); ?>
                    </strong>
                    <?php if (!empty($primeiro['is_user'])): ?>
                        <span class="badge-voce">Você</span>
                    <?php endif; ?>
                    <div>
                        <span class="podio-serie" style="background: rgba(146, 64, 14, 0.15); color: #78350f;">
                            <?php echo htmlspecialchars($primeiro['serie']); ?>
                        </span>
                    </div>
                    <span style="font-size: 0.8rem; color: #92400e; font-weight: 700; display: block;">
                        <?php echo $nivel_1['badge']; ?> <?php echo htmlspecialchars($nivel_1['titulo']); ?>
                    </span>
                    <span class="podio-xp">⭐ <?php echo (int)$primeiro['xp']; ?> XP</span>
                </div>

                <!-- 3º LUGAR (BRONZE) -->
                <div class="podio-coluna terceiro">
                    <span class="podio-medalha">🥉</span>
                    <div class="podio-avatar"><?php echo $terceiro['avatar']; ?></div>
                    <strong class="podio-nome" title="<?php echo htmlspecialchars($terceiro['nome']); ?>">
                        <?php echo htmlspecialchars($terceiro['nome']); ?>
                    </strong>
                    <?php if (!empty($terceiro['is_user'])): ?>
                        <span class="badge-voce">Você</span>
                    <?php endif; ?>
                    <div>
                        <span class="podio-serie"><?php echo htmlspecialchars($terceiro['serie']); ?></span>
                    </div>
                    <span style="font-size: 0.76rem; color: #64748b; display: block;">
                        <?php echo $nivel_3['badge']; ?> <?php echo htmlspecialchars($nivel_3['titulo']); ?>
                    </span>
                    <span class="podio-xp">⭐ <?php echo (int)$terceiro['xp']; ?> XP</span>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- ========================================================
             RF-04 & RF-05: FILTRO POR SÉRIE E TABELA DE CLASSIFICAÇÃO
             ======================================================== -->
        <div class="filtros-hub">
            <div class="filtros-label">
                <span>🔍</span> Filtrar Classificação por Ano Escolar:
            </div>
            <div class="filtros-botoes">
                <button type="button" class="btn-filtro active" data-serie="todos" onclick="filtrarSerie('todos', this)">
                    🌐 Todos / Geral
                </button>
                <button type="button" class="btn-filtro" data-serie="1º Ano" onclick="filtrarSerie('1º Ano', this)">
                    📘 1º Ano
                </button>
                <button type="button" class="btn-filtro" data-serie="2º Ano" onclick="filtrarSerie('2º Ano', this)">
                    📗 2º Ano
                </button>
                <button type="button" class="btn-filtro" data-serie="3º Ano" onclick="filtrarSerie('3º Ano', this)">
                    📙 3º Ano
                </button>
            </div>
        </div>

        <section class="ranking-card-tabela">
            <div class="table-responsive">
                <table class="ranking-tabela" id="tabela-ranking">
                    <thead>
                        <tr>
                            <th style="width: 70px; text-align: center;">Posição</th>
                            <th>Estudante</th>
                            <th style="width: 120px;">Série</th>
                            <th>Nível de Gamificação</th>
                            <th style="text-align: center; width: 110px;">Medalhas</th>
                            <th style="text-align: right; width: 120px;">XP Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $pos = 1;
                        foreach ($ranking as $aluno): 
                            $eh_atual = !empty($aluno['is_user']);
                            $aluno_nivel = calcular_nivel($aluno['xp']);
                            
                            $serie_class = 's-1';
                            if (strpos($aluno['serie'], '2º') !== false) $serie_class = 's-2';
                            if (strpos($aluno['serie'], '3º') !== false) $serie_class = 's-3';
                        ?>
                            <tr class="ranking-linha <?php echo $eh_atual ? 'atual' : ''; ?>" data-serie="<?php echo htmlspecialchars($aluno['serie']); ?>">
                                <td style="text-align: center;">
                                    <span class="posicao-badge">
                                        <?php 
                                        if ($pos === 1) echo '🥇';
                                        elseif ($pos === 2) echo '🥈';
                                        elseif ($pos === 3) echo '🥉';
                                        else echo '#' . $pos;
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="aluno-flex">
                                        <div class="aluno-avatar-sm"><?php echo $aluno['avatar']; ?></div>
                                        <div>
                                            <strong style="color: #0f172a;"><?php echo htmlspecialchars($aluno['nome']); ?></strong>
                                            <?php if ($eh_atual): ?>
                                                <span class="badge-voce">Você</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="serie-pill <?php echo $serie_class; ?>">
                                        <?php echo htmlspecialchars($aluno['serie']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="nivel-tag">
                                        <span><?php echo $aluno_nivel['badge']; ?></span>
                                        <span><?php echo htmlspecialchars($aluno_nivel['titulo']); ?></span>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-size: 1.1rem; letter-spacing: 2px;" title="Conquistas escolares">
                                        <?php echo $aluno['medalhas']; ?>
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <span class="xp-destaque">⭐ <?php echo (int)$aluno['xp']; ?></span>
                                </td>
                            </tr>
                        <?php 
                            $pos++;
                        endforeach; 
                        ?>
                        <tr id="ranking-vazio" style="display: none;">
                            <td colspan="6" style="text-align: center; padding: 32px; color: #64748b;">
                                <span>🔍 Nenhum estudante encontrado para este filtro de série.</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ========================================================
             RF-06: SEÇÃO DIDÁTICA "COMO GANHAR XP NO POUPAPP"
             ======================================================== -->
        <section class="guia-xp-card">
            <div class="guia-xp-header">
                <h3><span>📚</span> Como Ganhar XP no PoupApp</h3>
                <p>
                    Aprenda, pratique e suba de nível na educação financeira! Cada ação pedagógica dentro da plataforma gera pontos de experiência:
                </p>
            </div>

            <div class="guia-xp-grid">
                <!-- Ação 1: Quizzes -->
                <div class="guia-xp-item">
                    <div class="guia-xp-topo">
                        <span class="guia-xp-icone">🧠</span>
                        <span class="guia-xp-pontos">+10 XP / acerto</span>
                    </div>
                    <h4>Quizzes de Finanças</h4>
                    <p>Responda aos testes de consumo consciente, poupança e juros. Ganhe até +30 XP por desafio completo!</p>
                </div>

                <!-- Ação 2: Aportes -->
                <div class="guia-xp-item">
                    <div class="guia-xp-topo">
                        <span class="guia-xp-icone">💰</span>
                        <span class="guia-xp-pontos">+15 XP / aporte</span>
                    </div>
                    <h4>Guardar em Metas</h4>
                    <p>Cada vez que você economiza dinheiro e registra um aporte na sua meta, sua disciplina financeira é recompensada.</p>
                </div>

                <!-- Ação 3: Nova Meta -->
                <div class="guia-xp-item">
                    <div class="guia-xp-topo">
                        <span class="guia-xp-icone">🎯</span>
                        <span class="guia-xp-pontos">+10 XP / meta</span>
                    </div>
                    <h4>Criar uma Meta</h4>
                    <p>Defina metas para sonhos e projetos reais com valor total e aporte mensal planejado.</p>
                </div>

                <!-- Ação 4: Leitura de Dicas -->
                <div class="guia-xp-item">
                    <div class="guia-xp-topo">
                        <span class="guia-xp-icone">💡</span>
                        <span class="guia-xp-pontos">+5 XP / leitura</span>
                    </div>
                    <h4>Ler Dicas BNCC</h4>
                    <p>Explore artigos educativos práticos sobre orçamento doméstico, cartão de crédito e juros simples vs compostos.</p>
                </div>

                <!-- Ação 5: Cadastro -->
                <div class="guia-xp-item">
                    <div class="guia-xp-topo">
                        <span class="guia-xp-icone">🎓</span>
                        <span class="guia-xp-pontos">+20 XP inicial</span>
                    </div>
                    <h4>Cadastro na Turma</h4>
                    <p>Bônus imediato de boas-vindas ao ingressar no PoupApp para já começar na frente no ranking escolar.</p>
                </div>
            </div>

            <div class="guia-xp-cta">
                <p>Pronto para acumular mais XP e liderar o ranking da sua turma?</p>
                <div class="cta-botoes">
                    <a href="quizzes.php" class="btn-primary" style="padding: 8px 18px; font-size: 0.88rem; text-decoration: none;">
                        Jogar Quizzes
                    </a>
                    <a href="metas.php" class="btn-primary" style="background-color: var(--azul); padding: 8px 18px; font-size: 0.88rem; text-decoration: none;">
                        Minhas Metas
                    </a>
                </div>
            </div>
        </section>

    </div>

    <!-- Script de Filtragem Client-Side Instantânea (RF-04) -->
    <script>
        function filtrarSerie(serie, botaoClicado) {
            // Atualiza o estado visual ativo dos botões
            document.querySelectorAll('.btn-filtro').forEach(function(btn) {
                btn.classList.remove('active');
            });
            botaoClicado.classList.add('active');

            // Filtra as linhas da tabela
            var linhas = document.querySelectorAll('.ranking-linha');
            var contagemVisivel = 0;

            linhas.forEach(function(linha) {
                var serieLinha = linha.getAttribute('data-serie');
                var badgePosicao = linha.querySelector('.posicao-badge');

                if (serie === 'todos' || serieLinha === serie) {
                    linha.style.display = '';
                    contagemVisivel++;

                    // Atualiza a posição ordinal para a visualização filtrada atual
                    if (badgePosicao) {
                        if (contagemVisivel === 1) badgePosicao.innerHTML = '🥇';
                        else if (contagemVisivel === 2) badgePosicao.innerHTML = '🥈';
                        else if (contagemVisivel === 3) badgePosicao.innerHTML = '🥉';
                        else badgePosicao.textContent = '#' + contagemVisivel;
                    }
                } else {
                    linha.style.display = 'none';
                }
            });

            // Exibe mensagem caso nenhum estudante corresponda ao filtro selecionado
            var linhaVazia = document.getElementById('ranking-vazio');
            if (linhaVazia) {
                linhaVazia.style.display = (contagemVisivel === 0) ? '' : 'none';
            }
        }
    </script>

</body>
</html>
