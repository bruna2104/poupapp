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

                // Cria uma meta padrão para o estudante começar
                $stmt_meta = $pdo->prepare("INSERT INTO metas (usuario_id, nome, valor_total, valor_guardado, aporte_mensal) VALUES (?, ?, ?, ?, ?)");
                $stmt_meta->execute([$novo_id, 'Reserva de Emergência / Celular', 300.00, 20.00, 30.00]);

                // Auto login
                $_SESSION['usuario_id'] = $novo_id;
                $_SESSION['usuario_nome'] = $nome;
                $_SESSION['usuario_email'] = $email;
                $_SESSION['usuario_xp'] = 10; // Bônus de boas-vindas!

                $sucesso = true;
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
        .auth-container {
            max-width: 480px;
            margin: 40px auto;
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
            transition: background-color 0.2s, transform 0.1s;
        }

        .auth-btn:hover {
            background-color: var(--verde-escuro);
        }

        .auth-btn:active {
            transform: scale(0.99);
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

        .auth-sucesso {
            background-color: #dcfce7;
            color: #166534;
            padding: 20px;
            border-radius: 12px;
            font-size: 1rem;
            text-align: center;
            margin-bottom: 20px;
            line-height: 1.5;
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
            <a href="index.php" style="color: white; text-decoration: none; font-size: 0.9rem; opacity: 0.9;">← Voltar</a>
        </header>

        <div class="auth-card">
            <?php if ($sucesso): ?>
                <div class="auth-sucesso">
                    <div style="font-size: 2.2rem; margin-bottom: 8px;">🎉</div>
                    <strong>Conta criada com sucesso!</strong><br>
                    Você ganhou <strong>+10 XP</strong> de boas-vindas para começar sua jornada financeira.
                </div>
                <a href="index.php" class="auth-btn" style="display: block; text-align: center; text-decoration: none;">Acessar o PoupApp</a>
            <?php else: ?>
                <h2>Crie sua conta</h2>
                <p class="subtitulo">Aprenda a cuidar do seu dinheiro, junte XP e cumpra suas metas.</p>

                <?php if ($erro): ?>
                    <div class="auth-erro">⚠️ <?php echo htmlspecialchars($erro); ?></div>
                <?php endif; ?>

                <form method="POST" action="cadastro.php" class="auth-grid">
                    <div class="form-group">
                        <label for="nome">Seu nome ou apelido</label>
                        <input type="text" id="nome" name="nome" placeholder="Ex: Lucas Silva" value="<?php echo htmlspecialchars($nome ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Seu e-mail</label>
                        <input type="email" id="email" name="email" placeholder="nome@exemplo.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="senha">Crie uma senha (mínimo 6 caracteres)</label>
                        <input type="password" id="senha" name="senha" placeholder="••••••••" required>
                    </div>

                    <div class="form-group">
                        <label for="confirmar_senha">Confirme a senha</label>
                        <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="auth-btn">Começar minha jornada 🚀</button>
                </form>

                <p class="auth-rodape">
                    Já tem uma conta? <a href="login.php">Fazer login</a>
                </p>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>
