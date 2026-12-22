# Desenvolvimento

## 1. Metodologia obrigatória

O projeto segue **Spec-Driven Development**. Toda funcionalidade deve percorrer o ciclo:

**ESPECIFICAR → PLANEJAR → IMPLEMENTAR → TESTAR → REVISAR → DOCUMENTAR**

Nenhuma implementação deve começar sem especificação adequada e plano aprovado. Detalhes em [../specs/decisions/004-organizacao-das-funcionalidades.md](../specs/decisions/004-organizacao-das-funcionalidades.md) e [../specs/00-visao-geral.md](../specs/00-visao-geral.md).

## 2. Antes de implementar

1. Consultar as especificações em `specs/`.
2. Identificar regras de negócio, dependências, ambiguidades e contradições.
3. Criar ou atualizar `specs/features/<funcionalidade>/spec.md`.
4. Criar `plan.md` (plano técnico).
5. Solicitar aprovação para decisões relevantes de produto ou arquitetura.
6. Só então implementar dentro do escopo aprovado.

Não inventar regras de negócio. Quando faltar informação, registrar **Pendente de definição** ou perguntar.

## 3. Organização do repositório

| Caminho | Finalidade |
|---|---|
| `app/` | Código da aplicação (controllers, models, providers etc.) |
| `routes/` | Rotas web e console |
| `database/` | Migrations, factories e seeders |
| `resources/` | Views Blade, CSS e JavaScript |
| `config/` | Configurações do Laravel |
| `tests/` | Testes Unit e Feature |
| `specs/` | Fonte oficial de especificações, regras, arquitetura, banco, interface e decisões |
| `specs/features/` | Especificações por funcionalidade |
| `specs/decisions/` | Decisões técnicas e de produto (ADRs) |
| `docs/` | Documentação técnica e operacional |
| `.claude/rules/` | Regras de desenvolvimento para agentes |

## 4. Regras de desenvolvimento

- [../.claude/rules/backend.md](../.claude/rules/backend.md) — padrões de backend.
- [../.claude/rules/frontend.md](../.claude/rules/frontend.md) — padrões de interface.
- [../.claude/rules/database.md](../.claude/rules/database.md) — padrões de banco de dados.
- [../.claude/rules/tests.md](../.claude/rules/tests.md) — padrões de testes.

## 5. Comandos úteis

| Objetivo | Comando |
|---|---|
| Servidor local | `php artisan serve` |
| Vite em desenvolvimento | `npm run dev` |
| Build de recursos | `npm run build` |
| Executar testes | `composer test` ou `php artisan test` |
| Executar migrations | `php artisan migrate` |
| Criar um administrador | `php artisan studyspace:criar-admin` |
| Cadastrar Sistemas de Informação com a grade da Unoeste | `php artisan studyspace:cadastrar-grade sistemas-de-informacao` |
| Verificar o estilo do código | `vendor/bin/pint --test` |
| Instalação completa (script existente) | `composer run setup` |

Configuração de instalação em [instalacao.md](instalacao.md).

## 6. Git e commits

- O repositório utiliza Git.
- Seguir **Conventional Commits** em português, conforme as boas práticas definidas para o ambiente de trabalho: `tipo(escopo): descrição` no imperativo, minúscula, sem ponto final; corpo quando explicar o porquê; rodapé para referências e breaking changes.
- Commits pequenos, com um único propósito lógico, sem misturar tipos independentes.
- Não commitar `.env`, `vendor/`, `node_modules/`, `public/build` nem credenciais.
- Revisar `git status` e `git diff` antes de commitar.
- Não reescrever histórico já compartilhado.
- Não incluir coautoria de agentes/IA nas mensagens de commit.

Observação: o histórico atual contém apenas `first commit` e `FEAT: install laravel` (22/12/2026), anteriores à adoção desta documentação.

## 7. Situação atual do projeto

- Implementadas: autenticação, conta, usuários, cursos, disciplinas, progresso do estudante e materiais padrão. Ver [../specs/features/README.md](../specs/features/README.md).
- Próximo passo: definir se o estudante terá materiais próprios.
- Pendências em [../specs/02-regras-de-negocio.md](../specs/02-regras-de-negocio.md) e [../specs/04-arquitetura.md](../specs/04-arquitetura.md).

## 8. Documentação

- Manter atualizados `specs/`, `docs/` e `.claude/rules/`.
- Utilizar uma única fonte oficial por assunto e referenciar com links relativos.
- Registrar alterações relevantes em [changelog.md](changelog.md).
- Toda interface e documentação deve estar em português brasileiro.
