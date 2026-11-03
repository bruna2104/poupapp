<?php
require_once 'conexao.php';
$usuario_atual = get_usuario_logado();
$nivel_info = $usuario_atual ? calcular_nivel($usuario_atual['xp']) : null;
$pagina_atual = basename($_SERVER['PHP_SELF']);
?>
<header class="main-header">
    <a href="index.php" class="header-brand">
        <span style="font-size: 1.6rem;">💡</span>
        <div>
            <h1 style="line-height: 1.1;">PoupApp</h1>
            <span style="font-size: 0.65rem; color: #93c5fd; text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em; display: block;">Educação Financeira • Ensino Médio</span>
        </div>
    </a>

    <div class="header-actions">
        <?php if ($usuario_atual): ?>
            <div class="user-pill" title="Seu nível: <?php echo htmlspecialchars($nivel_info['titulo']); ?>">
                <span><?php echo $nivel_info['badge']; ?> <?php echo htmlspecialchars(explode(' ', $usuario_atual['nome'])[0]); ?></span>
                <span class="xp-tag">⭐ <?php echo (int)$usuario_atual['xp']; ?> XP</span>
            </div>
        <?php else: ?>
            <a href="login.php" style="color: white; text-decoration: none; font-size: 0.88rem; font-weight: 700; padding: 6px 14px; border-radius: 8px; background: rgba(255,255,255,0.15);">Entrar</a>
        <?php endif; ?>

        <button onclick="toggleMenu()" class="btn-header-menu" aria-label="Abrir Menu">
            ☰ <span style="display: inline-block;">Menu</span>
        </button>
    </div>

    <!-- Dropdown do Menu -->
    <nav id="menu-opcoes" class="nav-dropdown">
        <a href="index.php" class="<?php echo $pagina_atual === 'index.php' ? 'active' : ''; ?>">
            <span>🏠</span> Início
        </a>
        <a href="metas.php" class="<?php echo $pagina_atual === 'metas.php' ? 'active' : ''; ?>">
            <span>🎯</span> Minhas Metas
        </a>
        <a href="simulador.php" class="<?php echo $pagina_atual === 'simulador.php' ? 'active' : ''; ?>">
            <span>🚀</span> Simulador do Futuro
        </a>
        <a href="negocios.php" class="<?php echo $pagina_atual === 'negocios.php' ? 'active' : ''; ?>">
            <span>💼</span> Meu Negócio
        </a>
        <a href="quizzes.php" class="<?php echo in_array($pagina_atual, ['quizzes.php', 'jogar_quiz.php']) ? 'active' : ''; ?>">
            <span>🏆</span> Quizzes & Desafios
        </a>
        <a href="ranking.php" class="<?php echo $pagina_atual === 'ranking.php' ? 'active' : ''; ?>">
            <span>🥇</span> Ranking da Turma
        </a>
        <a href="dicas.php" class="<?php echo in_array($pagina_atual, ['dicas.php', 'ver_dica.php']) ? 'active' : ''; ?>">
            <span>💡</span> Dicas Financeiras
        </a>
        <a href="relatorio.php" class="<?php echo $pagina_atual === 'relatorio.php' ? 'active' : ''; ?>">
            <span>📄</span> Meu Relatório
        </a>
        <div class="nav-divider"></div>
        <a href="sobre.php" class="<?php echo $pagina_atual === 'sobre.php' ? 'active' : ''; ?>" style="color: var(--azul); font-weight: 700;">
            <span>🎓</span> Sobre o Projeto (BNCC)
        </a>
        <div class="nav-divider"></div>
        <?php if ($usuario_atual): ?>
            <a href="logout.php" style="color: #dc2626;">
                <span>🚪</span> Sair da Conta
            </a>
        <?php else: ?>
            <a href="login.php">
                <span>🔑</span> Entrar
            </a>
            <a href="cadastro.php" style="color: var(--verde); font-weight: 700;">
                <span>✨</span> Criar Conta
            </a>
        <?php endif; ?>
    </nav>
</header>

<script>
function toggleMenu() {
    var menu = document.getElementById("menu-opcoes");
    if (menu) {
        menu.classList.toggle("show");
    }
}

document.addEventListener('click', function(event) {
    var menu = document.getElementById("menu-opcoes");
    var btn = event.target.closest('.btn-header-menu');
    if (menu && menu.classList.contains("show") && !btn && !menu.contains(event.target)) {
        menu.classList.remove("show");
    }
});
</script>
