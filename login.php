<?php
require_once 'conexao.php';

$erro = '';

// Se já estiver logado, redireciona
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos.';
    } else {
        if ($pdo) {
            try {
                $stmt = $pdo->prepare("SELECT id, nome, email, senha, xp FROM usuarios WHERE email = ?");
                $stmt->execute([$email]);
                $usuario = $stmt->fetch();

                if ($usuario && password_verify($senha, $usuario['senha'])) {
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    $_SESSION['usuario_email'] = $usuario['email'];
                    $_SESSION['usuario_xp'] = (int)$usuario['xp'];

                    header("Location: index.php");
                    exit;
                } else {
                    $erro = 'E-mail ou senha incorretos.';
                }
            } catch (PDOException $e) {
                $erro = 'Não foi possível autenticar no momento. Tente novamente em instantes.';
            }
        } else {
            // Modo demonstração / fallback (sessão em nuvem ou sem MySQL local)
            $emailLower = strtolower($email);
            $contasDemo = [
                'mariana.souza@escola.edu.br' => ['id' => 2, 'nome' => 'Mariana Souza', 'xp' => 250],
                'lucas.silva@escola.edu.br'   => ['id' => 1, 'nome' => 'Lucas Silva',   'xp' => 120],
            ];

            if (isset($contasDemo[$emailLower])) {
                $_SESSION['usuario_id'] = $contasDemo[$emailLower]['id'];
                $_SESSION['usuario_nome'] = $contasDemo[$emailLower]['nome'];
                $_SESSION['usuario_email'] = $emailLower;
                $_SESSION['usuario_xp'] = $contasDemo[$emailLower]['xp'];
            } else {
                $localPart = explode('@', $email)[0] ?? 'Estudante';
                $nomeAmigavel = ucwords(trim(str_replace(['.', '_', '-'], ' ', $localPart)));
                $_SESSION['usuario_id'] = 1;
                $_SESSION['usuario_nome'] = $nomeAmigavel !== '' ? $nomeAmigavel : 'Estudante';
                $_SESSION['usuario_email'] = $email;
                $_SESSION['usuario_xp'] = 50;
            }

            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - PoupApp</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body.login-body {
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
                padding: 44px 42px;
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
            margin-bottom: 24px;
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
            margin-bottom: 26px;
            line-height: 1.45;
        }

        .auth-erro {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 0.88rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        .form-group input {
            width: 100%;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 14px;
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

        .auth-btn {
            background-color: #0f172a;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 13px 20px;
            font-size: 0.95rem;
            font-weight: 600;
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
            margin-top: 22px;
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

        /* Atalho retrátil de demonstração */
        .demo-details {
            margin-top: 22px;
            border-top: 1px solid #f1f5f9;
            padding-top: 14px;
        }

        .demo-details summary {
            list-style: none;
            cursor: pointer;
            font-size: 0.82rem;
            font-weight: 500;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            user-select: none;
            transition: color 0.15s ease;
        }

        .demo-details summary::-webkit-details-marker {
            display: none;
        }

        .demo-details summary:hover {
            color: #0f172a;
        }

        .demo-box {
            margin-top: 12px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .demo-hint {
            font-size: 0.78rem;
            color: #64748b;
            text-align: center;
        }

        .demo-actions {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
        }

        @media (min-width: 480px) {
            .demo-actions {
                grid-template-columns: 1fr 1fr;
            }
        }

        .demo-btn {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .demo-btn:hover {
            border-color: #0f172a;
            background-color: #f1f5f9;
        }
    </style>
</head>
<body class="login-body">

    <main class="auth-split">
        <section class="auth-brand-panel" aria-label="Apresentação PoupApp">
            <div>
                <a href="index.php" class="brand-logo">
                    <span aria-hidden="true">💡</span>
                    <span>PoupApp</span>
                </a>

                <p class="brand-headline">Organize hoje as escolhas que constroem sua independência.</p>

                <ul class="brand-features">
                    <li>
                        <span class="brand-dot" aria-hidden="true"></span>
                        <span>Metas com extrato</span>
                    </li>
                    <li>
                        <span class="brand-dot" aria-hidden="true"></span>
                        <span>Simuladores 50-30-20</span>
                    </li>
                    <li>
                        <span class="brand-dot" aria-hidden="true"></span>
                        <span>Quizzes &amp; Ranking</span>
                    </li>
                </ul>
            </div>

            <footer class="brand-footer">
                FAISP &bull; Prática de Pesquisa III
            </footer>
        </section>

        <section class="auth-form-panel" aria-label="Formulário de login">
            <a href="index.php" class="back-link">← Voltar ao início</a>

            <h1>Entrar na sua conta</h1>
            <p class="auth-subtitle">Acesse suas metas, simulações e evolução.</p>

            <?php if ($erro): ?>
                <div class="auth-erro" role="alert">⚠️ <?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="auth-form">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" autocomplete="email" required>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <div class="password-wrapper">
                        <input type="password" id="senha" name="senha" placeholder="••••••••" autocomplete="current-password" required>
                        <button type="button" id="toggle-senha" class="password-toggle" aria-label="Mostrar senha" aria-pressed="false">Mostrar</button>
                    </div>
                </div>

                <button type="submit" class="auth-btn">Entrar na minha conta</button>
            </form>

            <p class="auth-rodape">
                Ainda não tem conta? <a href="cadastro.php">Cadastre-se grátis</a>
            </p>

            <details class="demo-details">
                <summary>🎓 Conta de demonstração (Avaliação)</summary>
                <div class="demo-box">
                    <p class="demo-hint">Preenchimento rápido (senha: <code>123456</code>)</p>
                    <div class="demo-actions">
                        <button type="button" class="demo-btn" data-demo-email="mariana.souza@escola.edu.br">Mariana Souza</button>
                        <button type="button" class="demo-btn" data-demo-email="lucas.silva@escola.edu.br">Lucas Silva</button>
                    </div>
                </div>
            </details>
        </section>
    </main>

    <script>
        (function () {
            const senhaInput = document.getElementById('senha');
            const toggleBtn = document.getElementById('toggle-senha');
            const emailInput = document.getElementById('email');

            if (senhaInput && toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = senhaInput.type === 'password';
                    senhaInput.type = isPassword ? 'text' : 'password';
                    toggleBtn.textContent = isPassword ? 'Ocultar' : 'Mostrar';
                    toggleBtn.setAttribute('aria-label', isPassword ? 'Ocultar senha' : 'Mostrar senha');
                    toggleBtn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                });
            }

            document.querySelectorAll('[data-demo-email]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (emailInput && senhaInput) {
                        emailInput.value = btn.getAttribute('data-demo-email') || '';
                        senhaInput.value = '123456';
                        emailInput.focus();
                    }
                });
            });
        })();
    </script>

</body>
</html>
