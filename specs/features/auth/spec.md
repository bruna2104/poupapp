# 🔑 Especificação: Autenticação e Sessão (Auth)

## 1. Objetivo
Garantir o cadastro, autenticação e controle de sessão dos estudantes do Ensino Médio, permitindo a persistência do seu progresso, metas e XP.

## 2. Requisitos Funcionais
- **RF-01 (Cadastro):** Permitir cadastro com Nome, E-mail, Senha e Confirmação de Senha.
- **RF-02 (Validação):** Validar formato de e-mail, unicidade de e-mail e tamanho mínimo de senha (6 caracteres).
- **RF-03 (Bônus Inicial):** Conceder bônus de boas-vindas de +10 XP no cadastro.
- **RF-04 (Meta Inicial Automática):** Criar uma primeira meta pedagógica ("Reserva de Emergência / Celular") automaticamente para o novo usuário.
- **RF-05 (Login):** Validar credenciais contra o hash no banco (`password_verify`).
- **RF-06 (Sessão):** Armazenar `usuario_id`, `usuario_nome` e `usuario_xp` na sessão PHP.
- **RF-07 (Logout):** Destruir a sessão e remover cookies com segurança.

## 3. Arquivos de Referência
- `cadastro.php`
- `login.php`
- `logout.php`
- `conexao.php` (`get_usuario_logado()`)
