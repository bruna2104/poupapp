# 🔑 Especificação: Autenticação e Sessão (Auth)

## 1. Objetivo
Garantir o cadastro, autenticação e controle de sessão dos estudantes do Ensino Médio, permitindo a persistência do seu progresso, metas e XP em uma interface minimalista "Jovem Adulto" (paleta `#0f172a` / `#1e293b`).

## 2. Requisitos Funcionais
- **RF-01 (Cadastro):** Permitir cadastro com Nome, E-mail, Senha e Confirmação de Senha.
- **RF-02 (Validação):** Validar formato de e-mail, unicidade de e-mail e tamanho mínimo de senha (6 caracteres).
- **RF-03 (Bônus Inicial):** Conceder bônus de boas-vindas de +10 XP no cadastro.
- **RF-04 (Meta Inicial Automática):** Criar uma primeira meta pedagógica ("Reserva de Emergência / Celular") automaticamente para o novo usuário.
- **RF-05 (Login):** Validar credenciais contra o hash no banco (`password_verify`), mantendo fallback em sessão caso o MySQL esteja indisponível.
- **RF-06 (Sessão):** Armazenar `usuario_id`, `usuario_nome` e `usuario_xp` na sessão PHP.
- **RF-07 (Logout):** Destruir a sessão e remover cookies com segurança.

## 3. Requisitos de Design & UX — `login.php` e `cadastro.php`
- **RF-08 (Layout Split Clean `#0f172a` + Branco em `login.php`):**
  - Container unificado em 2 colunas no desktop (empilhado limpo no mobile):
    - **Painel Esquerdo (`#0f172a` / `#1e293b`):** Marca `💡 PoupApp`, frase curta sobre a transição para a vida adulta, 3 tópicos discretos do ecossistema e rodapé `FAISP • Prática de Pesquisa III`.
    - **Painel Direito (`#ffffff`):** Link discreto `← Voltar ao início`, formulário limpo com foco em `#0f172a` e botão primário sólido `#0f172a`.
- **RF-09 (Usabilidade no Campo de Senha):**
  - Controle discreto `Mostrar` / `Ocultar` integrado dentro do campo de senha via JavaScript.
- **RF-10 (Atalho Retrátil de Demonstração Acadêmica em `login.php`):**
  - Bloco `<details>` fechado por padrão (`🎓 Conta de demonstração (Avaliação)`) com preenchimento em 1 clique para contas de teste do seed (`123456`).
- **RF-11 (Layout Split Gêmeo em `cadastro.php`):**
  - Aplicar a mesma arquitetura visual split `#0f172a` + `#ffffff` de `login.php`, destacando no painel esquerdo o início da jornada (+10 XP de boas-vindas, primeira meta pronta e certificado BNCC) e rodapé `FAISP • Prática de Pesquisa III`.
  - No painel direito: link discreto `← Voltar ao início`, inputs limpos, botão `Mostrar / Ocultar` na senha, validação sutil em tempo real (indicando mínimo de 6 caracteres e confirmação coincidente) e botão primário `#0f172a`.
- **RF-12 (Estado de Sucesso Elegante em `cadastro.php`):**
  - Ao concluir o cadastro, exibir tela limpa de boas-vindas confirmando `+10 XP` e meta inicial criada, com CTA direto para `index.php`.

## 4. Arquivos de Referência
- `login.php`
- `cadastro.php`
- `logout.php`
- `conexao.php` (`get_usuario_logado()`)
- `specs/README.md`
