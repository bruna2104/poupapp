<?php
/**
 * 🧪 PoupApp - Suíte de Testes Automatizados (CLI / QA Acadêmico)
 *
 * Executável via terminal: php tests/test_runner.php
 *
 * Escopo de Validação (specs/architecture/testing.md):
 * - T1: Validação de sintaxe PHP (php -l) em todos os scripts do projeto.
 * - T2: Teste unitário de limites da função calcular_nivel($xp) (0, 39, 40, 99, 100, 199, 200).
 * - T3: Teste de precisão matemática dos juros compostos e da divisão proporcional 50-30-20.
 * - T4: Teste de segurança de credenciais com password_hash() e password_verify().
 * - T5: Validação do módulo de microempreendedorismo (negocios.php, precificação, margem e vocabulário).
 */

declare(strict_types=1);

// Configuração de ambiente e tratamento de erros
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Configura save_path seguro para sessões CLI
if (session_status() === PHP_SESSION_NONE) {
    if (!session_save_path() || !@is_writable(session_save_path())) {
        @session_save_path(sys_get_temp_dir());
    }
}

// Inicializa suporte a cores no terminal (Windows VT100 / Linux ANSI)
$has_ansi = (DIRECTORY_SEPARATOR === '/') ||
    (getenv('ANSICON') !== false) ||
    (getenv('ConEmuANSI') === 'ON') ||
    (getenv('TERM') !== false) ||
    (function_exists('sapi_windows_vt100_support') && @sapi_windows_vt100_support(STDOUT, true));

function color(string $text, string $code): string {
    global $has_ansi;
    return $has_ansi ? "\033[{$code}m{$text}\033[0m" : $text;
}

function green(string $text): string { return color($text, '32'); }
function red(string $text): string { return color($text, '31'); }
function yellow(string $text): string { return color($text, '33'); }
function cyan(string $text): string { return color($text, '36'); }
function bold(string $text): string { return color($text, '1'); }

/**
 * Runner simples e autônomo de testes (PHP Nativo)
 */
class TestRunner {
    private int $total = 0;
    private int $passed = 0;
    private int $failed = 0;
    private array $failures = [];
    private string $currentSuite = '';

    public function suite(string $id, string $title, string $desc = ''): void {
        $this->currentSuite = "{$id} - {$title}";
        echo "\n" . bold(cyan("==================================================================")) . "\n";
        echo bold(cyan("  [$id] $title")) . "\n";
        if ($desc !== '') {
            echo "  " . yellow($desc) . "\n";
        }
        echo bold(cyan("==================================================================")) . "\n";
    }

    public function assert(string $label, bool $condition, string $details = ''): void {
        $this->total++;
        if ($condition) {
            $this->passed++;
            echo "  " . green("[PASS] ✔") . " $label\n";
        } else {
            $this->failed++;
            $this->failures[] = [
                'suite' => $this->currentSuite,
                'label' => $label,
                'details' => $details
            ];
            echo "  " . red("[FAIL] ✖") . " $label\n";
            if ($details !== '') {
                echo "         " . red("↳ Detalhe: $details") . "\n";
            }
        }
    }

    public function assertEqual(string $label, mixed $expected, mixed $actual): void {
        $matches = ($expected === $actual);
        $details = $matches ? '' : "Esperado: " . json_encode($expected, JSON_UNESCAPED_UNICODE) . " | Obtido: " . json_encode($actual, JSON_UNESCAPED_UNICODE);
        $this->assert($label, $matches, $details);
    }

    public function assertDelta(string $label, float $expected, float $actual, float $delta = 0.01): void {
        $diff = abs($expected - $actual);
        $matches = ($diff <= $delta);
        $details = $matches ? '' : "Esperado: " . number_format($expected, 2, '.', '') . " (+/- {$delta}) | Obtido: " . number_format($actual, 2, '.', '') . " (Diferença: {$diff})";
        $this->assert($label, $matches, $details);
    }

    public function summarize(): int {
        echo "\n" . bold("==================================================================") . "\n";
        echo bold("  📊 RESUMO DA EXECUÇÃO DOS TESTES") . "\n";
        echo bold("==================================================================") . "\n";
        echo "  Total de verificações executadas : " . bold((string)$this->total) . "\n";
        echo "  Aprovados                        : " . green((string)$this->passed) . "\n";
        echo "  Falhas                           : " . ($this->failed > 0 ? red((string)$this->failed) : green("0")) . "\n";

        $percentage = $this->total > 0 ? round(($this->passed / $this->total) * 100, 1) : 0;
        echo "  Taxa de conformidade acadêmica   : " . ($percentage === 100.0 ? green("{$percentage}%") : red("{$percentage}%")) . "\n";
        echo "==================================================================\n";

        if ($this->failed === 0) {
            echo bold(green("  🎉 SUCESSO: Todos os testes passaram com 100% de aprovação!\n"));
            echo "==================================================================\n\n";
            return 0;
        } else {
            echo bold(red("  ❌ ATENÇÃO: Foram encontradas {$this->failed} falhas:\n"));
            foreach ($this->failures as $i => $fail) {
                $num = $i + 1;
                echo "    {$num}. [{$fail['suite']}] {$fail['label']}\n";
                if (!empty($fail['details'])) {
                    echo "       ↳ {$fail['details']}\n";
                }
            }
            echo "==================================================================\n\n";
            return 1;
        }
    }
}

// Instancia o runner
$runner = new TestRunner();
$baseDir = dirname(__DIR__);

echo bold("🎓 POUPAPP - SUÍTE DE TESTES AUTOMATIZADOS (QA & ENGENHARIA DE SOFTWARE)\n");
echo "Ambiente: PHP " . PHP_VERSION . " (" . PHP_SAPI . ") no " . PHP_OS_FAMILY . "\n";
echo "Diretório do Projeto: " . $baseDir . "\n";

// =============================================================================
// TESTE 1: Validação de Sintaxe Global (php -l)
// =============================================================================
$runner->suite('T1', 'Verificação Sintática Global (php -l)', 'Executa linter de sintaxe em todos os arquivos .php do projeto');

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($baseDir, FilesystemIterator::SKIP_DOTS)
);

$phpFiles = [];
foreach ($iterator as $item) {
    if ($item->isFile() && $item->getExtension() === 'php') {
        $filePath = $item->getRealPath();
        // Ignora pastas de controle de versão ou temporários caso existam
        if (strpos($filePath, DIRECTORY_SEPARATOR . '.git' . DIRECTORY_SEPARATOR) !== false) {
            continue;
        }
        $phpFiles[] = $filePath;
    }
}
sort($phpFiles);

foreach ($phpFiles as $file) {
    $rel = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $file);
    $cmd = escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($file) . ' 2>&1';
    $out = [];
    $code = 0;
    exec($cmd, $out, $code);
    $outStr = trim(implode(' ', $out));
    $runner->assert("Sintaxe válida: {$rel}", $code === 0, $outStr);
}

// Carrega as funções utilitárias do sistema para os testes unitários seguintes
require_once $baseDir . '/conexao.php';

// =============================================================================
// TESTE 2: Teste Unitário de Limites da Função calcular_nivel($xp)
// =============================================================================
$runner->suite('T2', 'Cálculo de Níveis por XP (Gamificação)', 'Valida os limites e faixas de transição de XP (0, 39, 40, 99, 100, 199, 200)');

$cenariosNivel = [
    ['xp' => 0,   'esperado' => 'Iniciante nas Finanças', 'badge' => '⭐', 'desc' => 'Limite inferior da faixa inicial (0 XP)'],
    ['xp' => 39,  'esperado' => 'Iniciante nas Finanças', 'badge' => '⭐', 'desc' => 'Limite superior antes da primeira evolução (39 XP)'],
    ['xp' => 40,  'esperado' => 'Poupador Consciente',   'badge' => '🌱', 'desc' => 'Limite de transição para Poupador Consciente (40 XP)'],
    ['xp' => 99,  'esperado' => 'Poupador Consciente',   'badge' => '🌱', 'desc' => 'Limite superior antes de Investidor Mirim (99 XP)'],
    ['xp' => 100, 'esperado' => 'Investidor Mirim',       'badge' => '📈', 'desc' => 'Limite de transição para Investidor Mirim (100 XP)'],
    ['xp' => 199, 'esperado' => 'Investidor Mirim',       'badge' => '📈', 'desc' => 'Limite superior antes de Mestre (199 XP)'],
    ['xp' => 200, 'esperado' => 'Mestre dos Investimentos','badge'=> '👑', 'desc' => 'Limite de transição para Mestre dos Investimentos (200 XP)'],
    ['xp' => 350, 'esperado' => 'Mestre dos Investimentos','badge'=> '👑', 'desc' => 'Pontuação avançada acima de 200 XP'],
];

foreach ($cenariosNivel as $c) {
    $res = calcular_nivel($c['xp']);
    $runner->assert(
        "XP {$c['xp']} => '{$c['esperado']}' ({$c['desc']})",
        isset($res['titulo']) && $res['titulo'] === $c['esperado'] && $res['badge'] === $c['badge'],
        "Retorno obtido: " . json_encode($res, JSON_UNESCAPED_UNICODE)
    );
}

// =============================================================================
// TESTE 3: Matemática Financeira do Simulador (Juros Compostos e Regra 50-30-20)
// =============================================================================
$runner->suite('T3', 'Matemática Financeira e Projeções', 'Valida cálculo de juros compostos com aportes mensais e divisão orçamentária 50-30-20');

// 3.1 Projeção de Juros Compostos:
// Parâmetros de referência: R$ 5,00/dia = R$ 150,00/mês | Taxa mensal = 0.8% (0.008 a.m.)
$valorDiario = 5.00;
$diasMes = 30;
$aporteMensal = $valorDiario * $diasMes; // 150.00
$taxaMensal = 0.008;

// 6 Meses
$acumulado6m = simular_investimento($aporteMensal, 6, $taxaMensal);
$bruto6m = $aporteMensal * 6; // 900.00
$esperado6m = 925.54;
$runner->assertDelta("Simulação 6 meses: R$ 150/mês a 0.8% a.m. (Esperado R$ 925,54)", $esperado6m, $acumulado6m, 0.05);
$runner->assert("Simulação 6 meses: rendimento de juros positivo (" . number_format($acumulado6m - $bruto6m, 2) . " > 0)", $acumulado6m > $bruto6m);

// 12 Meses (1 Ano)
$acumulado12m = simular_investimento($aporteMensal, 12, $taxaMensal);
$bruto12m = $aporteMensal * 12; // 1800.00
$esperado12m = 1896.40;
$runner->assertDelta("Simulação 12 meses: R$ 150/mês a 0.8% a.m. (Esperado R$ 1.896,40)", $esperado12m, $acumulado12m, 0.05);
$runner->assert("Simulação 12 meses: lucro de juros superior a R$ 90,00", ($acumulado12m - $bruto12m) > 90.00);

// 36 Meses (3 Anos / Fim do Ensino Médio)
$acumulado36m = simular_investimento($aporteMensal, 36, $taxaMensal);
$bruto36m = $aporteMensal * 36; // 5400.00
$esperado36m = 6279.14;
$runner->assertDelta("Simulação 36 meses: R$ 150/mês a 0.8% a.m. (Esperado R$ 6.279,14)", $esperado36m, $acumulado36m, 0.10);
$runner->assert("Simulação 36 meses: rendimento de juros expressivo (> R$ 850,00)", ($acumulado36m - $bruto36m) > 850.00);

// Caso limite: taxa zero (juros = 0) deve acumular exatamente a soma dos aportes
$acumuladoSemJuros = simular_investimento(100.00, 10, 0.0);
$runner->assertEqual("Caso de controle: taxa 0.0% resulta exatamente na soma dos aportes (R$ 1.000,00)", 1000.00, round($acumuladoSemJuros, 2));

// 3.2 Regra 50-30-20 da Mesada:
$rendaMesada = 200.00;
$divisao200 = calcular_regra_50_30_20($rendaMesada);
$runner->assertEqual("Regra 50-30-20 (R$ 200): 50% Necessidades = R$ 100,00", 100.00, round($divisao200['necessidades'], 2));
$runner->assertEqual("Regra 50-30-20 (R$ 200): 30% Desejos = R$ 60,00", 60.00, round($divisao200['desejos'], 2));
$runner->assertEqual("Regra 50-30-20 (R$ 200): 20% Futuro / Metas = R$ 40,00", 40.00, round($divisao200['futuro'], 2));
$soma200 = $divisao200['necessidades'] + $divisao200['desejos'] + $divisao200['futuro'];
$runner->assertEqual("Regra 50-30-20 (R$ 200): Soma dos 3 pilares equivale a 100% da renda", 200.00, round($soma200, 2));

$rendaEstagio = 700.00;
$divisao700 = calcular_regra_50_30_20($rendaEstagio);
$runner->assertEqual("Regra 50-30-20 (R$ 700 Jovem Aprendiz): 50% = R$ 350,00", 350.00, round($divisao700['necessidades'], 2));
$runner->assertEqual("Regra 50-30-20 (R$ 700 Jovem Aprendiz): 30% = R$ 210,00", 210.00, round($divisao700['desejos'], 2));
$runner->assertEqual("Regra 50-30-20 (R$ 700 Jovem Aprendiz): 20% = R$ 140,00", 140.00, round($divisao700['futuro'], 2));

// =============================================================================
// TESTE 4: Segurança e Hashing de Senhas (password_hash e password_verify)
// =============================================================================
$runner->suite('T4', 'Segurança e Criptografia de Credenciais', 'Valida algoritmo de hashing BCRYPT/Argon2 e verificação de integridade');

$senhaPlana = 'PoupApp#Aluno2026';
$hashGerado = password_hash($senhaPlana, PASSWORD_DEFAULT);

$runner->assert("Geração de hash não vazio e seguro", !empty($hashGerado) && strlen($hashGerado) >= 60);
$runner->assert("Hash utiliza padrão de cifra seguro (BCRYPT $2y$ ou compatível)", str_starts_with($hashGerado, '$2y$') || str_starts_with($hashGerado, '$2a$') || str_starts_with($hashGerado, '$argon2'));
$runner->assert("Hash é estritamente diferente da senha em texto claro", $hashGerado !== $senhaPlana);

// Autenticação positiva
$authSucesso = password_verify($senhaPlana, $hashGerado);
$runner->assert("password_verify(): Sucesso com senha legítima", $authSucesso === true);

// Autenticação negativa (senha incorreta)
$authFalha = password_verify('SenhaErrada123', $hashGerado);
$runner->assert("password_verify(): Rejeição com senha incorreta", $authFalha === false);

// Sensibilidade a maiúsculas/minúsculas
$authCase = password_verify(strtolower($senhaPlana), $hashGerado);
$runner->assert("password_verify(): Sensibilidade a maiúsculas/minúsculas preservada", $authCase === false);

// Resiliência contra rainbow tables (salts distintos geram hashes distintos para mesma senha)
$hashDuplicado = password_hash($senhaPlana, PASSWORD_DEFAULT);
$runner->assert("Salts dinâmicos e aleatórios: dois hashes da mesma senha são distintos", $hashGerado !== $hashDuplicado);
$runner->assert("Ambos os hashes distintos validam com sucesso a mesma senha", password_verify($senhaPlana, $hashDuplicado));

// Caracteres especiais e acentuação
$senhaComplexa = 'Educação!Financ€ira@2026_#$*';
$hashComplexo = password_hash($senhaComplexa, PASSWORD_DEFAULT);
$runner->assert("Suporte completo a caracteres especiais e UTF-8 acentuado", password_verify($senhaComplexa, $hashComplexo));

// =============================================================================
// TESTE 5: Microempreendedorismo Escolar (negocios.php, precificação e vocabulário)
// =============================================================================
$runner->suite('T5', 'Microempreendedorismo Escolar & Vitrine de Negócios', 'Valida integridade de negocios.php, cálculo de margem/reinvestimento e vocabulário formal');

// 5.1 Verificação direta de existencia e linter de negocios.php
$negociosFile = $baseDir . DIRECTORY_SEPARATOR . 'negocios.php';
$runner->assert("Arquivo negocios.php existe no projeto", file_exists($negociosFile));

$cmdNegocios = escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($negociosFile) . ' 2>&1';
$outNegocios = [];
$codeNegocios = 0;
exec($cmdNegocios, $outNegocios, $codeNegocios);
$runner->assert("negocios.php aprovado sem erros de sintaxe no linter", $codeNegocios === 0, trim(implode(' ', $outNegocios)));

// 5.2 Validação da função calcular_lucro_negocio()
$calcBrigadeiro = calcular_lucro_negocio(1.40, 3.50);
$runner->assertEqual("Brigadeiro (Custo R$ 1,40 / Venda R$ 3,50): Lucro R$ 2,10", 2.10, $calcBrigadeiro['lucro_unitario']);
$runner->assertEqual("Brigadeiro: Margem de Lucro 60.0%", 60.0, $calcBrigadeiro['margem_lucro']);
$runner->assertEqual("Brigadeiro: 50% Capital de Giro = R$ 1,05", 1.05, $calcBrigadeiro['reinvestimento_negocio']);
$runner->assertEqual("Brigadeiro: 50% Meta no PoupApp = R$ 1,05", 1.05, $calcBrigadeiro['reinvestimento_meta']);

// Caso Rifa de Formatura (Custo R$ 0,00 / Venda R$ 10,00)
$calcRifa = calcular_lucro_negocio(0.00, 10.00);
$runner->assertEqual("Rifa (Custo R$ 0,00 / Venda R$ 10,00): Lucro R$ 10,00", 10.00, $calcRifa['lucro_unitario']);
$runner->assertEqual("Rifa: Margem de Lucro 100.0%", 100.0, $calcRifa['margem_lucro']);
$runner->assertEqual("Rifa: 50% Reinvestimento Giro = R$ 5,00", 5.00, $calcRifa['reinvestimento_negocio']);
$runner->assertEqual("Rifa: 50% Reinvestimento Meta = R$ 5,00", 5.00, $calcRifa['reinvestimento_meta']);

// Caso Preço igual ao Custo (Lucro zero)
$calcZero = calcular_lucro_negocio(2.00, 2.00);
$runner->assertEqual("Margem Zero (Custo R$ 2,00 / Venda R$ 2,00): Lucro R$ 0,00", 0.00, $calcZero['lucro_unitario']);
$runner->assertEqual("Margem Zero: Margem de Lucro 0.0%", 0.0, $calcZero['margem_lucro']);

// 5.3 Validação de ausência do termo informal 'bico'/'bicos' nas telas principais
$arquivosVerificarVocabulario = ['index.php', 'simulador.php', 'ver_dica.php', 'negocios.php'];
foreach ($arquivosVerificarVocabulario as $arqNome) {
    $caminhoArq = $baseDir . DIRECTORY_SEPARATOR . $arqNome;
    if (file_exists($caminhoArq)) {
        $conteudo = file_get_contents($caminhoArq);
        $temBico = preg_match('/\bbicos?\b/ui', $conteudo);
        $runner->assert("Vocabulário adequado em {$arqNome} (sem gírias informais 'bico'/'bicos')", !$temBico);
    }
}

// Finaliza a suíte e encerra com código de saída correto
$exitCode = $runner->summarize();
exit($exitCode);
