# Regras de Banco de Dados

## 1. Tecnologias e padrões obrigatórios

- MariaDB 11.4.12
- Motor InnoDB
- Charset `utf8mb4`
- Collation `utf8mb4_unicode_ci`
- Eloquent ORM e migrations do Laravel
- Ambiente local com a mesma versão do banco de produção

Ver [../../specs/05-banco-de-dados.md](../../specs/05-banco-de-dados.md) e [../../specs/decisions/002-escolha-do-mariadb.md](../../specs/decisions/002-escolha-do-mariadb.md).

## 2. Alterações estruturais

- Toda alteração estrutural deve ser feita por migration.
- Migrations devem ser versionadas e refletir o estado real do banco.
- Não alterar diretamente a estrutura do banco fora de migrations.
- Não executar migrations ou comandos que modifiquem banco de dados sem autorização.
- Não apagar dados existentes sem autorização.
- Não editar migrations já executadas quando isso comprometer o histórico; criar nova migration para correções.

## 3. Modelagem

- Definir índices e chaves estrangeiras adequadamente.
- Preservar a integridade dos dados.
- Utilizar transações quando necessário.
- Nomear tabelas e colunas conforme as convenções do Laravel (tabelas em plural, chaves estrangeiras `*_id`, timestamps `created_at`/`updated_at`).
- Não presumir curso único: o modelo deve suportar organização independente por curso, conforme RN-01 a RN-03 em [../../specs/02-regras-de-negocio.md](../../specs/02-regras-de-negocio.md). O modelo concreto de cursos, disciplinas, vínculos e conteúdos está pendente de definição.
- Não criar tabelas, colunas ou relacionamentos sem requisito especificado.

## 4. Charset e engine

- Garantir que tabelas e colunas utilizem `utf8mb4` / `utf8mb4_unicode_ci`.
- Garantir o uso de InnoDB.
- Observação: as migrations padrão atuais não declaram `engine` explicitamente e a configuração de conexão mantém `engine` como `null`; ponto pendente de verificação.

## 5. Ambientes e divergências

- O `.env` local usa `DB_CONNECTION=mysql` apesar de o SGBD definido ser MariaDB; `config/database.php` disponibiliza a conexão `mariadb` (DIV-06).
- O `.env.example` aponta para SQLite (DIV-04).
- Os testes usam SQLite em memória (`phpunit.xml`), divergente da regra de paridade com produção (DIV-05).
- Essas divergências estão registradas em [../../specs/04-arquitetura.md](../../specs/04-arquitetura.md) e **pendentes de decisão**. Não alterar configurações sem autorização.

## 6. Estado atual

Somente as tabelas padrão do Laravel existem (`users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`). Não há tabelas de domínio do StudySpace.

## 7. Segurança das credenciais

- Nunca versionar `.env` nem expor credenciais em documentação, logs ou código.
- Credenciais de banco ficam restritas ao ambiente local/servidor.
