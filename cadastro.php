<?php
require_once 'conexao.php';

$erro = '';
$sucesso = false;

// Se já estiver logado, redireciona
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Por favor, informe um e-mail válido.';
    } elseif ($senha !== $confirmar_senha) {
        $erro = 'As senhas não coincidem.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha precisa ter pelo menos 6 caracteres.';
    } else {
        if ($pdo) {
            try {
                // Verifica se e-mail já existe
                $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
                $stmt->execute([$email]);

                if ($stmt->fetch()) {
                    $erro = 'Esse e-mail já está cadastrado. Que tal fazer login?';
                } else {
                    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, xp) VALUES (?, ?, ?, 10)");
                    $stmt->execute([$nome, $email, $senha_hash]);

                    $novo_id = $pdo->lastInsertId();

                    // Cria uma meta padrão para o estudante começar (isolada para não impedir o cadastro)
                    try {
                        $stmt_meta = $pdo->prepare("INSERT INTO metas (usuario_id, nome, valor_total, valor_guardado, aporte_mensal) VALUES (?, ?, ?, ?, ?)");
                        $stmt_meta->execute([$novo_id, 'Reserva de Emergência / Celular', 300.00, 20.00, 30.00]);
                    } catch (PDOException $eMeta) {
                        // Não interrompe o cadastro caso a meta inicial falhe
                    }

                    // Auto login
                    $_SESSION['usuario_id'] = $novo_id;
                    $_SESSION['usuario_nome'] = $nome;
                    $_SESSION['usuario_email'] = $email;
                    $_SESSION['usuario_xp'] = 10; // Bônus de boas-vindas!

                    $sucesso = true;
                }
            } catch (PDOException $e) {
                $erro = 'Não foi possível concluir o cadastro no momento. Tente novamente em instantes.';
            }
        } else {
            // Se MySQL não estiver ativo, loga em modo convidado / sessão
            $_SESSION['usuario_id'] = rand(100, 999);
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_email'] = $email;
            $_SESSION['usuario_xp'] = 10;
            $sucesso = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body.auth-body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 16px;
        }

        .auth-split {
            width: 100%;
            max-width: 900px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr;
        }

        @media (min-width: 768px) {
            .auth-split {
                grid-template-columns: 5fr 6fr;
            }
        }

        /* Painel Esquerdo */
        .auth-brand-panel {
            background: linear-gradient(155deg, #0f172a 0%, #1e293b 100%);
            color: #f8fafc;
            padding: 32px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 28px;
        }

        @media (min-width: 768px) {
            .auth-brand-panel {
                padding: 44px 38px;
            }
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .brand-headline {
            margin-top: 22px;
            font-size: 1.3rem;
            font-weight: 600;
            line-height: 1.4;
            color: #f1f5f9;
            letter-spacing: -0.01em;
        }

        .brand-features {
            list-style: none;
            margin-top: 26px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .brand-features li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: #cbd5e1;
        }

        .brand-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background-color: #94a3b8;
            flex-shrink: 0;
        }

        .brand-footer {
            font-size: 0.78rem;
            color: #94a3b8;
            letter-spacing: 0.02em;
            border-top: 1px solid rgba(148, 163, 184, 0.16);
            padding-top: 16px;
        }

        /* Painel Direito */
        .auth-form-panel {
            background-color: #ffffff;
            padding: 32px 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        @media (min-width: 768px) {
            .auth-form-panel {
                padding: 40px 42px;
            }
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            margin-bottom: 20px;
            width: fit-content;
            transition: color 0.15s ease;
        }

        .back-link:hover {
            color: #0f172a;
        }

        .auth-form-panel h1 {
            font-size: 1.55rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }

        .auth-subtitle {
            font-size: 0.92rem;
            color: #64748b;
            margin-bottom: 22px;
            line-height: 1.45;
        }

        .auth-erro {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 0.88rem;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 0.95rem;
            color: #0f172a;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-group input:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1);
        }

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            padding-right: 78px;
        }

        .password-toggle {
            position: absolute;
            right: 8px;
            background: transparent;
            border: none;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .password-toggle:hover {
            color: #0f172a;
            background-color: #f1f5f9;
        }

        .password-toggle:focus-visible {
            outline: 2px solid #0f172a;
            outline-offset: 1px;
        }

        .field-hint {
            margin-top: 6px;
            font-size: 0.78rem;
            color: #64748b;
            line-height: 1.35;
            transition: color 0.15s ease;
        }

        .field-hint.is-valid {
            color: #15803d;
        }

        .field-hint.is-invalid {
            color: #b91c1c;
        }

        .auth-btn {
            display: block;
            width: 100%;
            background-color: #0f172a;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 13px 20px;
            font-size: 0.95rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            margin-top: 4px;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .auth-btn:hover {
            background-color: #1e293b;
        }

        .auth-btn:active {
            transform: translateY(1px);
        }

        .auth-rodape {
            margin-top: 20px;
            font-size: 0.9rem;
            color: #64748b;
            text-align: center;
        }

        .auth-rodape a {
            color: #0f172a;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-rodape a:hover {
            text-decoration: underline;
        }

        /* Estado de Sucesso (RF-12) */
        .success-state {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .success-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .success-summary {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .success-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 0.88rem;
            color: #334155;
        }

        .success-item strong {
            color: #0f172a;
            font-weight: 600;
        }
    </style>
</head>
<body class="auth-body">

    <main class="auth-split">
        <section class="auth-brand-panel" aria-label="Apresentação PoupApp">
            <div>
                <a href="index.php" class="brand-logo">
                    <span aria-hidden="true">💡</span>
                    <span>PoupApp</span>
                </a>

                <p class="brand-headline">Comece sua jornada financeira na transição para a vida adulta.</p>

                <ul class="brand-features">
                    <li>
                        <span class="brand-dot" aria-hidden="true"></span>
                        <span>+10 XP de boas-vindas</span>
                    </li>
                    <li>
                        <span class="brand-dot" aria-hidden="true"></span>
                        <span>Primeira meta configurada</span>
                    </li>
                    <li>
                        <span class="brand-dot" aria-hidden="true"></span>
                        <span>Certificado acadêmico BNCC</span>
                    </li>
                </ul>
            </div>

            <footer class="brand-footer">
                FAISP &bull; Prática de Pesquisa III
            </footer>
        </section>

        <section class="auth-form-panel" aria-label="Formulário de cadastro">
            <?php if ($sucesso): ?>
                <div class="success-state">
                    <div class="success-badge" aria-hidden="true">✓</div>

                    <div>
                        <h1>Conta criada com sucesso</h1>
                        <p class="auth-subtitle" style="margin-bottom: 0;">Tudo pronto para começar sua organização financeira.</p>
                    </div>

                    <div class="success-summary">
                        <div class="success-item">
                            <span>Bônus inicial creditado</span>
                            <strong>+10 XP de boas-vindas</strong>
                        </div>
                        <div class="success-item">
                            <span>Primeira meta pronta</span>
                            <strong>Reserva de Emergência / Celular</strong>
                        </div>
                    </div>

                    <a href="index.php" class="auth-btn">Acessar o PoupApp</a>
                </div>
            <?php else: ?>
                <a href="index.php" class="back-link">← Voltar ao início</a>

                <h1>Criar sua conta</h1>
                <p class="auth-subtitle">Configure seu perfil para acompanhar metas, simulações e XP.</p>

                <?php if ($erro): ?>
                    <div class="auth-erro" role="alert">⚠️ <?php echo htmlspecialchars($erro); ?></div>
                <?php endif; ?>

                <form method="POST" action="cadastro.php" class="auth-form">
                    <div class="form-group">
                        <label for="nome">Nome ou apelido</label>
                        <input type="text" id="nome" name="nome" placeholder="Ex: Lucas Silva" value="<?php echo htmlspecialchars($nome ?? ''); ?>" autocomplete="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" autocomplete="email" required>
                    </div>

                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <div class="password-wrapper">
                            <input type="password" id="senha" name="senha" placeholder="••••••••" autocomplete="new-password" minlength="6" required>
                            <button type="button" class="password-toggle" data-toggle-for="senha" aria-label="Mostrar senha" aria-pressed="false">Mostrar</button>
                        </div>
                        <p id="senha-hint" class="field-hint" aria-live="polite">Mínimo de 6 caracteres.</p>
                    </div>

                    <div class="form-group">
                        <label for="confirmar_senha">Confirmar senha</label>
                        <div class="password-wrapper">
                            <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="••••••••" autocomplete="new-password" required>
                            <button type="button" class="password-toggle" data-toggle-for="confirmar_senha" aria-label="Mostrar confirmação de senha" aria-pressed="false">Mostrar</button>
                        </div>
                        <p id="confirmar-hint" class="field-hint" aria-live="polite">Repita a mesma senha.</p>
                    </div>

                    <button type="submit" class="auth-btn">Criar minha conta</button>
                </form>

                <p class="auth-rodape">
                    Já tem uma conta? <a href="login.php">Fazer login</a>
                </p>
            <?php endif; ?>
        </section>
    </main>

    <script>
        (function () {
            document.querySelectorAll('[data-toggle-for]').forEach(function (btn) {
                const targetId = btn.getAttribute('data-toggle-for');
                const input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;

                btn.addEventListener('click', function () {
                    const isPassword = input.type === 'password';
                    const isConfirm = targetId === 'confirmar_senha';
                    input.type = isPassword ? 'text' : 'password';
                    btn.textContent = isPassword ? 'Ocultar' : 'Mostrar';
                    btn.setAttribute(
                        'aria-label',
                        isPassword
                            ? (isConfirm ? 'Ocultar confirmação de senha' : 'Ocultar senha')
                            : (isConfirm ? 'Mostrar confirmação de senha' : 'Mostrar senha')
                    );
                    btn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                });
            });

            const senhaInput = document.getElementById('senha');
            const confirmarInput = document.getElementById('confirmar_senha');
            const senhaHint = document.getElementById('senha-hint');
            const confirmarHint = document.getElementById('confirmar-hint');

            function atualizarFeedbackSenha() {
                if (!senhaInput || !senhaHint) return;
                const valor = senhaInput.value;

                if (valor.length === 0) {
                    senhaHint.textContent = 'Mínimo de 6 caracteres.';
                    senhaHint.className = 'field-hint';
                } else if (valor.length >= 6) {
                    senhaHint.textContent = '✓ Mínimo de 6 caracteres atingido.';
                    senhaHint.className = 'field-hint is-valid';
                } else {
                    const faltam = 6 - valor.length;
                    senhaHint.textContent = 'Falta' + (faltam > 1 ? 'm ' : ' ') + faltam + ' caractere' + (faltam > 1 ? 's' : '') + ' (mínimo 6).';
                    senhaHint.className = 'field-hint is-invalid';
                }
            }

            function atualizarFeedbackConfirmacao() {
                if (!senhaInput || !confirmarInput || !confirmarHint) return;
                const senha = senhaInput.value;
                const confirmacao = confirmarInput.value;

                if (confirmacao.length === 0) {
                    confirmarHint.textContent = 'Repita a mesma senha.';
                    confirmarHint.className = 'field-hint';
                } else if (senha === confirmacao) {
                    confirmarHint.textContent = '✓ As senhas coincidem.';
                    confirmarHint.className = 'field-hint is-valid';
                } else {
                    confirmarHint.textContent = 'As senhas ainda não coincidem.';
                    confirmarHint.className = 'field-hint is-invalid';
                }
            }

            if (senhaInput) {
                senhaInput.addEventListener('input', function () {
                    atualizarFeedbackSenha();
                    atualizarFeedbackConfirmacao();
                });
            }

            if (confirmarInput) {
                confirmarInput.addEventListener('input', atualizarFeedbackConfirmacao);
            }
        })();
    </script>

</body>
</html>
