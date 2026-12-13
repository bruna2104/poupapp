<?php
// Inicia a sessão se ainda não tiver sido iniciada
if (session_status() === PHP_SESSION_NONE) {
    if (php_sapi_name() === 'cli' && (!session_save_path() || !@is_writable(session_save_path()))) {
        @session_save_path(sys_get_temp_dir());
    }
    @session_start();
}

$envHost = getenv('DB_HOST');
$envPort = getenv('DB_PORT');
$envUser = getenv('DB_USER');
$envPass = getenv('DB_PASS');
$envName = getenv('DB_NAME');

$host = ($envHost !== false && $envHost !== '') ? $envHost : 'localhost';
$port = ($envPort !== false && $envPort !== '') ? $envPort : '3306';
$user = ($envUser !== false && $envUser !== '') ? $envUser : 'root';
$pass = ($envPass !== false) ? $envPass : '';
$dbname = ($envName !== false && $envName !== '') ? $envName : 'poupapp';

$pdo = null;
$db_erro = null;

$isRenderSemBanco = (getenv('RENDER') !== false && getenv('RENDER') !== '') && ($envHost === false || $envHost === '');

if (!$isRenderSemBanco) {
try {
    // 1. Tenta conectar ao MySQL (sem especificar banco ainda, para garantir criação se necessário)
    $pdo_temp = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 2
    ]);

    // Cria o banco de dados caso não exista
    $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // 2. Conecta diretamente ao banco poupapp
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 2
    ]);

    // 3. Cria automaticamente as tabelas necessárias se não existirem (individualmente com fallback sem FK)
    $tabelas = [
        'usuarios' => [
            'primary' => "CREATE TABLE IF NOT EXISTS usuarios (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nome VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL UNIQUE,
                senha VARCHAR(255) NOT NULL,
                xp INT DEFAULT 0,
                criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB",
            'fallback' => null,
        ],
        'metas' => [
            'primary' => "CREATE TABLE IF NOT EXISTS metas (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NULL,
                nome VARCHAR(100) NOT NULL,
                valor_total DECIMAL(10,2) NOT NULL,
                valor_guardado DECIMAL(10,2) DEFAULT 0.00,
                aporte_mensal DECIMAL(10,2) DEFAULT 0.00,
                criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
            ) ENGINE=InnoDB",
            'fallback' => "CREATE TABLE IF NOT EXISTS metas (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NULL,
                nome VARCHAR(100) NOT NULL,
                valor_total DECIMAL(10,2) NOT NULL,
                valor_guardado DECIMAL(10,2) DEFAULT 0.00,
                aporte_mensal DECIMAL(10,2) DEFAULT 0.00,
                criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB",
        ],
        'aportes' => [
            'primary' => "CREATE TABLE IF NOT EXISTS aportes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                meta_id INT NOT NULL,
                valor DECIMAL(10,2) NOT NULL,
                criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (meta_id) REFERENCES metas(id) ON DELETE CASCADE
            ) ENGINE=InnoDB",
            'fallback' => "CREATE TABLE IF NOT EXISTS aportes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                meta_id INT NOT NULL,
                valor DECIMAL(10,2) NOT NULL,
                criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB",
        ],
        'historico_quiz' => [
            'primary' => "CREATE TABLE IF NOT EXISTS historico_quiz (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NULL,
                quiz_id INT NOT NULL,
                xp_ganho INT NOT NULL,
                acertos INT NOT NULL,
                total_perguntas INT NOT NULL,
                data_conclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
            ) ENGINE=InnoDB",
            'fallback' => "CREATE TABLE IF NOT EXISTS historico_quiz (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NULL,
                quiz_id INT NOT NULL,
                xp_ganho INT NOT NULL,
                acertos INT NOT NULL,
                total_perguntas INT NOT NULL,
                data_conclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB",
        ],
        'produtos_negocio' => [
            'primary' => "CREATE TABLE IF NOT EXISTS produtos_negocio (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NULL,
                titulo VARCHAR(150) NOT NULL,
                descricao TEXT NULL,
                categoria VARCHAR(50) NOT NULL,
                custo_unitario DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                preco_venda DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                contato VARCHAR(100) NOT NULL,
                turma VARCHAR(50) NOT NULL,
                criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
            ) ENGINE=InnoDB",
            'fallback' => "CREATE TABLE IF NOT EXISTS produtos_negocio (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NULL,
                titulo VARCHAR(150) NOT NULL,
                descricao TEXT NULL,
                categoria VARCHAR(50) NOT NULL,
                custo_unitario DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                preco_venda DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                contato VARCHAR(100) NOT NULL,
                turma VARCHAR(50) NOT NULL,
                criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB",
        ],
    ];

    foreach ($tabelas as $sqls) {
        try {
            $pdo->exec($sqls['primary']);
        } catch (PDOException $e) {
            if (!empty($sqls['fallback'])) {
                try {
                    $pdo->exec($sqls['fallback']);
                } catch (PDOException $eFallback) {
                    // Continua inicialização mesmo se a tabela legada já existir com outro formato
                }
            }
        }
    }

    // 4. Migração automática de colunas legadas via SHOW COLUMNS
    $migracoes = [
        'usuarios' => [
            'xp' => 'INT DEFAULT 0',
            'criado_em' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        ],
        'metas' => [
            'usuario_id' => 'INT NULL',
            'nome' => "VARCHAR(100) NOT NULL DEFAULT ''",
            'valor_total' => 'DECIMAL(10,2) NOT NULL DEFAULT 0.00',
            'valor_guardado' => 'DECIMAL(10,2) DEFAULT 0.00',
            'aporte_mensal' => 'DECIMAL(10,2) DEFAULT 0.00',
            'criado_em' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        ],
    ];

    foreach ($migracoes as $tabela => $colunasEsperadas) {
        try {
            $stmtCols = $pdo->query("SHOW COLUMNS FROM `$tabela`");
            $colunasExistentes = $stmtCols ? $stmtCols->fetchAll(PDO::FETCH_COLUMN, 0) : [];
            foreach ($colunasEsperadas as $coluna => $definicao) {
                if (!in_array($coluna, $colunasExistentes, true)) {
                    try {
                        $pdo->exec("ALTER TABLE `$tabela` ADD COLUMN `$coluna` $definicao");
                    } catch (PDOException $eAlter) {
                        // Evita interromper outras migrações caso uma coluna não possa ser alterada
                    }
                }
            }
        } catch (PDOException $eShow) {
            // Ignora falha de inspeção caso a tabela não esteja acessível
        }
    }

    // 5. Auto-seeding seguro de contas de demonstração para login.php
    try {
        $contasDemo = [
            ['nome' => 'Mariana Souza', 'email' => 'mariana.souza@escola.edu.br', 'xp' => 250],
            ['nome' => 'Lucas Silva',   'email' => 'lucas.silva@escola.edu.br',   'xp' => 120],
        ];
        $stmtCheckDemo = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmtInsertDemo = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, xp) VALUES (?, ?, ?, ?)");

        foreach ($contasDemo as $demo) {
            $stmtCheckDemo->execute([$demo['email']]);
            if (!$stmtCheckDemo->fetch()) {
                $stmtInsertDemo->execute([
                    $demo['nome'],
                    $demo['email'],
                    password_hash('123456', PASSWORD_DEFAULT),
                    $demo['xp'],
                ]);
            }
        }
    } catch (PDOException $eSeed) {
        // Silencia erro de auto-seeding para não quebrar a aplicação
    }

} catch (Exception $e) {
    $db_erro = $e->getMessage();
    // Continua execução em modo sessão caso o MySQL do XAMPP não esteja iniciado no momento
}
}

/**
 * Função utilitária para buscar o usuário logado atualmente
 */
function get_usuario_logado() {
    global $pdo;
    if (!isset($_SESSION['usuario_id'])) {
        return null;
    }

    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT id, nome, email, xp FROM usuarios WHERE id = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $user = $stmt->fetch();
            if ($user) {
                $_SESSION['usuario_xp'] = $user['xp'];
                $_SESSION['usuario_nome'] = $user['nome'];
                return $user;
            }
        } catch (PDOException $e) {
            // Em caso de falha inesperada no PDO, recorre ao fallback de sessão
        }
    }

    // Fallback via sessão
    return [
        'id' => $_SESSION['usuario_id'],
        'nome' => $_SESSION['usuario_nome'] ?? 'Estudante',
        'email' => $_SESSION['usuario_email'] ?? '',
        'xp' => $_SESSION['usuario_xp'] ?? 0
    ];
}

/**
 * Função para calcular o nível do estudante com base no XP
 */
function calcular_nivel($xp) {
    if ($xp >= 200) {
        return ['titulo' => 'Mestre dos Investimentos', 'badge' => '👑', 'cor' => '#8b5cf6'];
    } elseif ($xp >= 100) {
        return ['titulo' => 'Investidor Mirim', 'badge' => '📈', 'cor' => '#3b82f6'];
    } elseif ($xp >= 40) {
        return ['titulo' => 'Poupador Consciente', 'badge' => '🌱', 'cor' => '#22c55e'];
    } else {
        return ['titulo' => 'Iniciante nas Finanças', 'badge' => '⭐', 'cor' => '#f59e0b'];
    }
}

/**
 * Função para simular investimento com juros compostos e aportes mensais
 */
if (!function_exists('simular_investimento')) {
    function simular_investimento($aporte_mensal, $meses, $taxa = 0.008) {
        $acumulado = 0;
        for ($i = 1; $i <= $meses; $i++) {
            $acumulado = ($acumulado + $aporte_mensal) * (1 + $taxa);
        }
        return $acumulado;
    }
}

/**
 * Função para calcular a divisão orçamentária da Regra 50-30-20
 */
if (!function_exists('calcular_regra_50_30_20')) {
    function calcular_regra_50_30_20($renda_mensal) {
        return [
            'necessidades' => $renda_mensal * 0.50,
            'desejos' => $renda_mensal * 0.30,
            'futuro' => $renda_mensal * 0.20,
        ];
    }
}

/**
 * Função para calcular lucro, margem e recomendação de reinvestimento (50% Negócio / 50% Meta)
 */
if (!function_exists('calcular_lucro_negocio')) {
    function calcular_lucro_negocio(float $custo_unitario, float $preco_venda): array {
        $lucro_unitario = $preco_venda - $custo_unitario;
        $margem_lucro = $preco_venda > 0 ? ($lucro_unitario / $preco_venda) * 100 : 0.0;
        $reinvestimento_negocio = $lucro_unitario > 0 ? $lucro_unitario * 0.50 : 0.0;
        $reinvestimento_meta = $lucro_unitario > 0 ? $lucro_unitario * 0.50 : 0.0;

        return [
            'custo_unitario' => round($custo_unitario, 2),
            'preco_venda' => round($preco_venda, 2),
            'lucro_unitario' => round($lucro_unitario, 2),
            'margem_lucro' => round($margem_lucro, 1),
            'reinvestimento_negocio' => round($reinvestimento_negocio, 2),
            'reinvestimento_meta' => round($reinvestimento_meta, 2),
        ];
    }
}
