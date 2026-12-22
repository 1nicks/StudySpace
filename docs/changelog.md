# Changelog

Todas as alterações relevantes do StudySpace devem ser registradas neste arquivo.
Formato de data: DD/MM/AAAA.

## [Documentação inicial] — 22/12/2026

### Adicionado

- Documentação de especificação em `specs/`:
  - `00-visao-geral.md`
  - `01-requisitos.md`
  - `02-regras-de-negocio.md`
  - `03-perfis-e-permissoes.md`
  - `04-arquitetura.md`
  - `05-banco-de-dados.md`
  - `06-interface-e-identidade-visual.md`
  - `features/README.md`
  - especificações preliminares de funcionalidades:
    - `features/autenticacao/` (`spec.md`, `plan.md`, `test-cases.md`)
    - `features/cursos/` (`spec.md`, `plan.md`, `test-cases.md`)
    - `features/disciplinas/` (`spec.md`, `plan.md`, `test-cases.md`)
    - `features/usuarios/` (`spec.md`, `plan.md`, `test-cases.md`)
- Registros de decisão em `specs/decisions/`:
  - `001-escolha-do-laravel.md`
  - `002-escolha-do-mariadb.md`
  - `003-padrao-de-autenticacao.md` (pendente de definição)
  - `004-organizacao-das-funcionalidades.md`
- Regras de desenvolvimento em `.claude/rules/`:
  - `backend.md`
  - `frontend.md`
  - `database.md`
  - `tests.md`
- Documentação operacional em `docs/`:
  - `instalacao.md`
  - `desenvolvimento.md`
  - `implantacao.md`
  - `changelog.md`

### Alterado

- Nenhum arquivo de código, configuração ou documento preexistente do sistema foi alterado.
- Os arquivos `.md` que existiam vazios em `docs/`, `specs/decisions/` e `.claude/rules/` foram preenchidos.

### Observações

- Tokens de cor documentados em [../specs/06-interface-e-identidade-visual.md](../specs/06-interface-e-identidade-visual.md) (`--bg`, `--surface`, `--text`, `--primary`, `--secondary`, com `data-theme` `dark`/`light`).
- A documentação registra o estado real do repositório: esqueleto Laravel 13 sem funcionalidades de negócio implementadas.
- Divergências e pendências identificadas foram registradas em [../specs/04-arquitetura.md](../specs/04-arquitetura.md) e nos demais documentos de especificação.

## Histórico anterior do repositório

Registros de commits existentes antes do início desta documentação:

- **22/12/2026** — `39a37f4` — `FEAT: install laravel` (instalação do esqueleto Laravel)
- **22/12/2026** — `7a831af` — `first commit`
