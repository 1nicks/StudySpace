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

## 2. Configuração

- `config/database.php` usa `mariadb` como conexão padrão. As conexões `mysql` e `mariadb` declaram InnoDB, `utf8mb4` e `utf8mb4_unicode_ci`.
- `.env.example` aponta para o banco `studyspace` em `127.0.0.1:3306`, sem senha preenchida.
- `phpunit.xml` usa SQLite em memória. O GitHub Actions executa a mesma suíte também em MariaDB 11.4.12.

## 3. Tabelas de apoio e de usuários

### 3.1 `users`

| Coluna | Tipo | Restrições |
|---|---|---|
| `id` | inteiro autoincremental | chave primária |
| `name` | string | obrigatório |
| `email` | string | obrigatório, único |
| `email_verified_at` | timestamp | nulo enquanto o e-mail não é confirmado. Volta a ser nulo quando o e-mail muda |
| `password` | string | obrigatório, hash |
| `remember_token` | string | nulo permitido |
| `role` | string(20) | `student` (padrão) ou `administrator`, indexado |
| `is_active` | booleano | padrão verdadeiro, indexado |
| `course_id` | inteiro | nulo para administrador, chave estrangeira para `courses` com `RESTRICT` |
| `photo_path` | string | nulo sem foto. Caminho do arquivo no disco `local` |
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

## 4. Tabelas de domínio

### 4.1 `courses`

| Coluna | Tipo | Restrições |
|---|---|---|
| `id` | inteiro autoincremental | chave primária |
| `name` | string(150) | obrigatório, único |
| `acronym` | string(20) | nulo permitido, único |
| `is_active` | booleano | padrão verdadeiro, indexado |
| `created_at`, `updated_at` | timestamps | nulo permitido |

### 4.2 `subjects`

| Coluna | Tipo | Restrições |
|---|---|---|
| `id` | inteiro autoincremental | chave primária |
| `course_id` | inteiro | obrigatório, chave estrangeira para `courses` com `RESTRICT` |
| `name` | string(150) | obrigatório, único por curso |
| `code` | string(30) | nulo permitido, único por curso |
| `term` | inteiro pequeno | período, nulo permitido |
| `workload_hours` | inteiro pequeno | carga horária em horas, nulo permitido |
| `is_active` | booleano | padrão verdadeiro, indexado |
| `created_at`, `updated_at` | timestamps | nulo permitido |

### 4.3 `enrollments`

| Coluna | Tipo | Restrições |
|---|---|---|
| `id` | inteiro autoincremental | chave primária |
| `user_id` | inteiro | obrigatório, chave estrangeira para `users` com `RESTRICT` |
| `subject_id` | inteiro | obrigatório, chave estrangeira para `subjects` com `RESTRICT` |
| `status` | string(20) | `not_taken`, `in_progress` ou `completed` |
| `created_at`, `updated_at` | timestamps | nulo permitido |

O par `user_id` e `subject_id` é único. A falta de registro equivale a `not_taken`.

### 4.4 `materials`

| Coluna | Tipo | Restrições |
|---|---|---|
| `id` | inteiro autoincremental | chave primária |
| `subject_id` | inteiro | obrigatório, chave estrangeira para `subjects` com `RESTRICT` |
| `type` | string(10) | `link`, `file` ou `text` |
| `title` | string(150) | obrigatório |
| `description` | string(500) | nulo permitido |
| `url` | string(2048) | só para `link` |
| `content` | mediumText | só para `text` |
| `file_path`, `file_name` | string | só para `file`: caminho no disco privado e nome mostrado no download |
| `file_size` | inteiro | só para `file`, em bytes |
| `position` | inteiro | ordem na disciplina, com índice composto `(subject_id, position)` |
| `is_active` | booleano | padrão verdadeiro |
| `created_at`, `updated_at` | timestamps | nulo permitido |

### 4.5 `study_items`

| Coluna | Tipo | Restrições |
|---|---|---|
| `id` | inteiro autoincremental | chave primária |
| `user_id` | inteiro | dono, chave estrangeira para `users` com `RESTRICT` |
| `subject_id` | inteiro | chave estrangeira para `subjects` com `RESTRICT` |
| `parent_id` | inteiro | pasta em que o item está, nulo fora de pastas, chave estrangeira para `study_items` com `RESTRICT` |
| `type` | string(20) | `folder`, `document` ou `note` |
| `name` | string(150) | obrigatório |
| `content` | mediumText | só para `note` |
| `file_path`, `file_name` | string | só para `document`: caminho no disco privado e nome do arquivo enviado |
| `file_size` | inteiro | só para `document`, em bytes |
| `created_at`, `updated_at` | timestamps | nulo permitido |
| `deleted_at` | timestamp | preenchido quando o dono remove. A linha e o arquivo continuam guardados |

Índice composto `(user_id, subject_id, parent_id)`.

### 4.6 `study_item_shares`

| Coluna | Tipo | Restrições |
|---|---|---|
| `id` | inteiro autoincremental | chave primária |
| `study_item_id` | inteiro | chave estrangeira para `study_items` com `RESTRICT` |
| `user_id` | inteiro | pessoa convidada, chave estrangeira para `users` com `RESTRICT`. Nulo quando não havia conta com o e-mail |
| `email` | string | e-mail informado no convite |
| `status` | string(20) | `pending`, `accepted`, `declined`, `revoked` ou `left`, com índice composto `(user_id, status)` |
| `invited_at`, `responded_at` | timestamps | data do convite e da última resposta ou retirada |
| `created_at`, `updated_at` | timestamps | nulo permitido |

Uma pessoa tem no máximo um convite por item: único em `(study_item_id, user_id)`.

## 5. Relacionamentos

- Um curso tem várias disciplinas, e cada disciplina pertence a um curso.
- Uma disciplina tem vários materiais, e cada material pertence a uma disciplina.
- Um usuário tem vários itens pessoais, cada um em uma disciplina. Uma pasta contém outros itens do mesmo dono e da mesma disciplina, o que a aplicação garante.
- Um item pessoal tem vários convites, um por pessoa.
- Um curso tem vários estudantes, e cada estudante pertence a um curso.
- Um estudante tem uma marcação por disciplina, em `enrollments`.
- `sessions.user_id` referencia `users.id` sem chave estrangeira, como no padrão do Laravel.

A regra "estudante tem curso, administrador não tem" é garantida pela aplicação (`UserService` e `UserRequest`), porque a coluna aceita nulo.

## 6. Seeders e factories

- `DatabaseSeeder` não cria dados. O usuário de teste padrão do Laravel foi removido, porque tinha senha conhecida.
- As grades de `database/grades` só entram no banco pelo comando `studyspace:cadastrar-grade`.
- As factories de `User`, `Course`, `Subject` e `Enrollment` servem apenas aos testes.

## 7. Pendências

- Exclusão definitiva de itens pessoais removidos.

## 8. Regras de implementação

Padrões obrigatórios para alterações no banco estão em [.claude/rules/database.md](../.claude/rules/database.md).
