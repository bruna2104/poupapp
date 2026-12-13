# ☁️ Especificação: Deploy em Nuvem (Render.com + Docker)

## 1. Objetivo
Permitir a publicação gratuita e automatizada do PoupApp no **Render.com** diretamente a partir do repositório GitHub (`bruna2104/poupapp`), preservando 100% da compatibilidade local com o XAMPP.

## 2. Requisitos Técnicos

### RF-01 (Container Docker PHP 8.2 + Apache)
- Criar `Dockerfile` na raiz baseado em `php:8.2-apache`:
  - Instalar extensões `pdo` e `pdo_mysql`.
  - Copiar os arquivos do projeto para `/var/www/html/`.
  - Adaptar dinamicamente a porta do Apache para respeitar a variável de ambiente `${PORT:-80}` exigida pelo Render.com.
- Criar `.dockerignore` excluindo `.git`, `specs`, `tests`, `README.md` e arquivos temporários, evitando exposição do diretório `.git` na imagem web.

### RF-02 (Conexão Cloud-Ready em `conexao.php`)
- Suportar variáveis de ambiente opcionais (`DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`) com fallback padrão para XAMPP local (`localhost`, `3306`, `root`, `''`, `poupapp`).
- Definir `PDO::ATTR_TIMEOUT => 2`.
- Quando estiver executando no Render (`getenv('RENDER')`) sem `DB_HOST` configurado, ativar imediatamente o modo resiliente em sessão (`$pdo = null`) sem atraso de conexão.

### RF-03 (Experiência Completa das Contas Demo em Modo Sessão — `login.php`)
- Quando `$pdo` for nulo (modo nuvem sem banco externo / contingência), reconhecer as contas de demonstração (`mariana.souza@escola.edu.br` -> `Mariana Souza`, `250 XP`; `lucas.silva@escola.edu.br` -> `Lucas Silva`, `120 XP`) para que o botão de demonstração funcione com fidelidade total.

## 3. Arquivos de Referência
- `Dockerfile`
- `.dockerignore`
- `conexao.php`
- `login.php`
- `tests/test_runner.php`
