# 💡 PoupApp - Central de Especificações Técnicas (Specs)

> **Contexto:** Trabalho Acadêmico Universitário de Educação Financeira voltado para estudantes do Ensino Médio (alinhado às competências da BNCC).

---

## 📌 Status Geral dos Módulos

| Módulo | Descrição | Status | Especificação |
| :--- | :--- | :--- | :--- |
| **Página Inicial (Home)** | Redesign minimalista "Jovem Adulto" (Fintech/Clean) | `Concluído` | [`features/home/spec.md`](features/home/spec.md) |
| **Vitrine Empreendedora** | Meu Primeiro Negócio (Mural escolar + Calculadora de Lucro) | `Concluído` | [`features/empreendedorismo/spec.md`](features/empreendedorismo/spec.md) |
| **Infra & Database** | Conexão PDO, auto-migração, contingência e script SQL | `Concluído (M1)` | [`database/schema.md`](database/schema.md) |
| **Minhas Metas** | Metas com barra de progresso, extrato de aportes e badges | `Concluído (M2)` | [`features/metas/spec.md`](features/metas/spec.md) |
| **Relatório & Certificação** | Certificado consolidado para avaliação docente e PDF | `Concluído (M3)` | [`features/relatorio/spec.md`](features/relatorio/spec.md) |
| **Suíte de Testes (QA)** | Test runner CLI nativo (Lint, Gamificação, Matemática, Hashing) | `Concluído (M4)` | [`architecture/testing.md`](architecture/testing.md) |
| **Ranking da Turma** | Hub completo de gamificação escolar (Pódio, Duelo, Filtros) | `Concluído (M5)` | [`features/ranking/spec.md`](features/ranking/spec.md) |
| **Autenticação (Auth)** | Cadastro, login com BCRYPT, sessão e perfil | `Implementado (Baseline)` | [`features/auth/spec.md`](features/auth/spec.md) |
| **Simulador do Futuro** | Efeito do lanche e Regra 50-30-20 da mesada | `Implementado (Baseline)` | [`features/simulador/spec.md`](features/simulador/spec.md) |
| **Quizzes & Gamificação**| Quizzes com feedback didático, pontuação e XP | `Implementado (Baseline)` | [`features/quizzes/spec.md`](features/quizzes/spec.md) |
| **Dicas Financeiras** | Pílulas de microlearning, filtros e desafios | `Implementado (Baseline)` | [`features/dicas/spec.md`](features/dicas/spec.md) |
| **Documentação BNCC** | Página institucional de avaliação acadêmica | `Implementado (Baseline)` | [`features/sobre/spec.md`](features/sobre/spec.md) |

---

## 🏛️ Estrutura da Central de Specs

```text
specs/
├── README.md                 # Este índice geral e status dos módulos
├── architecture/
│   ├── stack.md              # Tecnologias, convenções e diretrizes de governança
│   └── testing.md            # Automação de testes em CLI (T1 a T5)
├── database/
│   └── schema.md             # Modelagem de dados, tabelas e integridade relacional
└── features/
    ├── home/spec.md          # Especificação da Home Minimalista "Jovem Adulto"
    ├── empreendedorismo/spec.md # Especificação da Vitrine Escolar e Lucro
    ├── auth/spec.md          # Especificação de Autenticação e Sessão
    ├── metas/spec.md         # Especificação de Metas e Aportes
    ├── relatorio/spec.md     # Especificação do Relatório e Certificado Escolar
    ├── simulador/spec.md     # Especificação de Cálculos e Simulações
    ├── quizzes/spec.md       # Especificação do Motor de Quizzes
    ├── dicas/spec.md         # Especificação das Pílulas de Conteúdo
    ├── ranking/spec.md       # Especificação do Hub de Ranking Escolar
    └── sobre/spec.md         # Especificação da Apresentação Acadêmica (BNCC)
```
