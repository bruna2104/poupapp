# 🧪 Especificação: Suíte de Testes Automatizados (CLI)

## 1. Objetivo
Fornecer uma ferramenta de automação de testes executável via terminal (`php tests/test_runner.php`) que garanta a integridade sintática e funcional da aplicação sem necessidade de frameworks pesados (PHPUnit), demonstrando boas práticas de Engenharia de Software e QA para a avaliação acadêmica.

## 2. Escopo dos Testes
- **T1 (Verificação Sintática Global):** Executa lint (`php -l`) em todos os scripts `.php` da raiz e subdiretórios.
- **T2 (Cálculo de Níveis por XP):** Valida os limites de fronteira da função `calcular_nivel($xp)`:
  - XP < 40 -> "Iniciante nas Finanças"
  - XP 40 a 99 -> "Poupador Consciente"
  - XP 100 a 199 -> "Investidor Mirim"
  - XP >= 200 -> "Mestre dos Investimentos"
- **T3 (Matemática Financeira do Simulador):** Valida as projeções de juros compostos da economia diária e divisão 50/30/20.
- **T4 (Segurança e Hashing):** Valida geração de hash BCRYPT e correspondência via `password_verify()`.

## 3. Saída e Execução
- Comando: `php tests/test_runner.php`
- Saída: Terminal com contagem de testes executados, aprovados e reprovados.
