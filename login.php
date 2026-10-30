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
        } else {
            // Modo demonstração / fallback
            $_SESSION['usuario_id'] = 1;
            $_SESSION['usuario_nome'] = 'Estudante';
            $_SESSION['usuario_email'] = $email;
            $_SESSION['usuario_xp'] = 50;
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
        .auth-container {
            max-width: 440px;
            margin: 50px auto;
        }

        .auth-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
        }

        .auth-card h2 {
            font-size: 1.6rem;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .auth-card p.subtitulo {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 24px;
        }

        .auth-grid {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .form-group label {
            font-weight: 600;
            color: #475569;
            font-size: 0.85rem;
            display: block;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 0.95rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: var(--verde);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15);
        }

        .auth-btn {
            background-color: var(--verde);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 14px 24px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.2s;
        }

        .auth-btn:hover {
            background-color: var(--verde-escuro);
        }

        .auth-erro {
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .auth-rodape {
            margin-top: 24px;
            font-size: 0.92rem;
            color: #64748b;
            text-align: center;
        }

        .auth-rodape a {
            color: var(--azul);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-rodape a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container auth-container">

        <header style="background-color: var(--azul); border-radius: 12px; padding: 15px 25px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <a href="index.php" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <span style="font-size: 1.5rem;">💡</span>
                <h1 style="color: white; margin: 0; font-size: 1.4rem; font-weight: bold;">PoupApp</h1>
            </a>
            <a href="index.php" style="color: white; text-decoration: none; font-size: 0.9rem; opacity: 0.9;">← Início</a>
        </header>

        <div class="auth-card">
            <h2>Bem-vindo de volta! 👋</h2>
            <p class="subtitulo">Acesse sua conta para continuar sua evolução financeira.</p>

            <?php if ($erro): ?>
                <div class="auth-erro">⚠️ <?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="auth-grid">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="••••••••" required>
                </div>

                <button type="submit" class="auth-btn">Entrar na minha conta</button>
            </form>

            <p class="auth-rodape">
                Ainda não tem conta? <a href="cadastro.php">Cadastre-se grátis</a>
            </p>
        </div>

    </div>

</body>
</html>
