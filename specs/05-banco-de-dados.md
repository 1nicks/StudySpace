# StudySpace — Banco de Dados

## 1. Definições estabelecidas

| Item | Definição |
|---|---|
| SGBD | MariaDB 11.4.12 |
| Mecanismo | InnoDB |
| Charset | `utf8mb4` |
| Collation | `utf8mb4_unicode_ci` |
| Ambiente local | Mesma versão do banco de produção |
| Alterações estruturais | Exclusivamente via migrations |
| Integridade | Índices e chaves estrangeiras adequados; transações quando necessário |
| Exclusão de dados | Nunca excluir dados existentes sem autorização |

Fonte: instruções do projeto e `CLAUDE.md`. Ver [decisions/002-escolha-do-mariadb.md](decisions/002-escolha-do-mariadb.md).

## 2. Configuração observada

Em `config/database.php`:

- conexão padrão lida de `DB_CONNECTION` (padrão do arquivo: `sqlite`);
- conexões `mysql` e `mariadb` disponíveis, ambas com charset `utf8mb4` e collation `utf8mb4_unicode_ci` por padrão;
- opção `engine` não definida nas conexões (`null`), portanto o mecanismo fica a cargo do servidor; as migrations não declaram `InnoDB` explicitamente.

No `.env` local:

- `DB_CONNECTION=mysql`, banco `studyspace`, host `127.0.0.1`, porta `3306`, `DB_CHARSET=utf8mb4`, `DB_COLLATION=utf8mb4_unicode_ci`.
- Credenciais não são reproduzidas nesta documentação.

Em `phpunit.xml` (testes): `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`.

## 3. Tabelas existentes (esqueleto do Laravel)

As únicas tabelas previstas pelas migrations atuais são as padrão do Laravel. Nenhuma tabela de domínio do StudySpace existe.

### 3.1 `users`

| Coluna | Tipo | Restrições |
|---|---|---|
| `id` | inteiro autoincremental | chave primária |
| `name` | string | obrigatório |
| `email` | string | obrigatório, único |
| `email_verified_at` | timestamp | nulo permitido |
| `password` | string | obrigatório |
| `remember_token` | string | nulo permitido |
| `created_at`, `updated_at` | timestamps | nulo permitido |

### 3.2 `password_reset_tokens`

| Coluna | Tipo | Restrições |
|---|---|---|
| `email` | string | chave primária |
| `token` | string | obrigatório |
| `created_at` | timestamp | nulo permitido |

### 3.3 `sessions`

| Coluna | Tipo | Restrições |
|---|---|---|
| `id` | string | chave primária |
| `user_id` | inteiro | nulo permitido, indexado (sem chave estrangeira declarada) |
| `ip_address` | string(45) | nulo permitido |
| `user_agent` | text | nulo permitido |
| `payload` | longText | obrigatório |
| `last_activity` | inteiro | indexado |

### 3.4 `cache` e `cache_locks`

| Tabela | Colunas |
|---|---|
| `cache` | `key` (PK string), `value` (mediumText), `expiration` (bigInteger indexado) |
| `cache_locks` | `key` (PK string), `owner` (string), `expiration` (bigInteger indexado) |

### 3.5 `jobs`, `job_batches` e `failed_jobs`

| Tabela | Colunas principais |
|---|---|
| `jobs` | `id` (PK), `queue` (indexado), `payload`, `attempts`, `reserved_at` (nulo), `available_at`, `created_at` |
| `job_batches` | `id` (PK string), `name`, `total_jobs`, `pending_jobs`, `failed_jobs`, `failed_job_ids`, `options` (nulo), `cancelled_at` (nulo), `created_at`, `finished_at` (nulo) |
| `failed_jobs` | `id` (PK), `uuid` (único), `connection`, `queue`, `payload`, `exception`, `failed_at`; índice composto `(connection, queue, failed_at)` |

Essas tabelas dão suporte às configurações atuais de sessão, cache e fila usando o driver `database`.

## 4. Relacionamentos existentes

- `sessions.user_id` referencia conceitualmente `users.id`, porém **não há constraint de chave estrangeira** declarada na migration padrão.
- Não existem relacionamentos de domínio (curso, disciplina, usuário-curso, conteúdo etc.) implementados.

## 5. Entidades de domínio

**Pendente de definição.**

As áreas de cursos, disciplinas, usuários, conteúdos, recursos de estudo, administração e permissões foram declaradas como escopo, mas não há modelo de dados definido. Não devem ser presumidas tabelas, colunas ou relações. Itens que precisam ser definidos:

- entidade de curso e seus atributos;
- entidade de disciplina e vínculo com curso;
- vínculo entre usuário e curso;
- perfis/permissões;
- organização de conteúdos e recursos de estudo;
- regras de exclusão (física ou lógica) e integridade entre entidades.

Ver [02-regras-de-negocio.md](02-regras-de-negocio.md) para as regras e ambiguidades relacionadas.

## 6. Seeders e factories

- `DatabaseSeeder` cria um usuário de teste (`Test User`, `test@example.com`) via `UserFactory`. Esse comportamento é padrão do Laravel e **não representa regra de negócio** do StudySpace.
- `UserFactory` existe apenas para o modelo `User`. **Pendente de definição** se será mantida ou adaptada.

## 7. Divergências e pendências

| Código | Item | Status |
|---|---|---|
| DIV-05 | Testes utilizam SQLite em memória em vez de MariaDB 11.4.12 | Divergência registrada em [04-arquitetura.md](04-arquitetura.md) |
| DIV-06 | `.env` usa `DB_CONNECTION=mysql` embora o SGBD definido seja MariaDB; conexão `mariadb` disponível em `config/database.php` | Pendente de decisão |
| — | Migrations não declaram explicitamente `InnoDB`; depende do padrão do servidor | Pendente de verificação/decisão |
| — | `.env.example` aponta para SQLite, divergindo do banco definido | Pendente de atualização (ver [docs/instalacao.md](../docs/instalacao.md)) |
| — | Modelo de dados de domínio | Pendente de definição |

## 8. Regras de implementação

Padrões obrigatórios para alterações no banco estão em [.claude/rules/database.md](../.claude/rules/database.md).
