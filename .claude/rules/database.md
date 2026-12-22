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
- Não presumir curso único: o modelo deve suportar organização independente por curso, conforme RN-01 a RN-03 em [../../specs/02-regras-de-negocio.md](../../specs/02-regras-de-negocio.md). Materiais do próprio estudante estão pendentes de definição.
- Não criar tabelas, colunas ou relacionamentos sem requisito especificado.

## 4. Charset e engine

- Garantir que tabelas e colunas utilizem `utf8mb4` / `utf8mb4_unicode_ci`.
- Garantir o uso de InnoDB.
- `config/database.php` declara InnoDB nas conexões `mysql` e `mariadb`.

## 5. Ambientes

- `.env.example` e a configuração padrão usam a conexão `mariadb`.
- `phpunit.xml` usa SQLite em memória na máquina local. O GitHub Actions também testa em MariaDB 11.4.12, então as migrations precisam funcionar nos dois.
- Não alterar configurações sem autorização.

## 6. Estado atual

Além das tabelas padrão do Laravel, existem `courses`, `subjects`, `enrollments` e `materials`, e `users` tem `role`, `is_active`, `course_id` e `photo_path`. Ver [../../specs/05-banco-de-dados.md](../../specs/05-banco-de-dados.md).

## 7. Segurança das credenciais

- Nunca versionar `.env` nem expor credenciais em documentação, logs ou código.
- Credenciais de banco ficam restritas ao ambiente local/servidor.
