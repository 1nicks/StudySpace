# DEC-002 — Escolha do MariaDB

## 1. Identificador

DEC-002

## 2. Título

Escolha do MariaDB como banco de dados

## 3. Contexto

O StudySpace necessita de persistência relacional para dados acadêmicos (usuários, cursos, disciplinas, conteúdos e recursos). A configuração de banco do projeto foi definida junto com o conjunto tecnológico da aplicação.

## 4. Decisão tomada

Adotar:

- MariaDB 11.4.12 como SGBD;
- InnoDB como mecanismo de armazenamento;
- `utf8mb4` como conjunto de caracteres;
- `utf8mb4_unicode_ci` como collation;
- mesmas versões entre ambiente local e produção;
- migrations como único meio de alteração estrutural.

**Status:** confirmada (decisão já estabelecida nas instruções do projeto).

## 5. Justificativa

A decisão já estava estabelecida, não havendo registro textual de alternativas avaliadas. A fundamentação histórica detalhada está **pendente de detalhamento**.

## 6. Consequências

- O ambiente local deve operar com MariaDB 11.4.12, mesma versão de produção.
- `config/database.php` define as conexões `mysql` e `mariadb` com charset `utf8mb4` e collation `utf8mb4_unicode_ci`; o `.env` local usa `DB_CONNECTION=mysql` (DIV-06 em [../04-arquitetura.md](../04-arquitetura.md)).
- O `.env.example` aponta para SQLite (DIV-04), divergente da decisão.
- A configuração de testes (`phpunit.xml`) usa SQLite em memória (DIV-05), divergente da regra de paridade com produção.
- As migrations padrão do Laravel não declaram explicitamente o mecanismo InnoDB; o `engine` das conexões está como `null` (padrão do servidor). Ponto pendente de verificação.
- Somente as tabelas padrão do Laravel existem; o modelo de dados de domínio está pendente de definição ([../05-banco-de-dados.md](../05-banco-de-dados.md)).

## 7. Referências

- [../05-banco-de-dados.md](../05-banco-de-dados.md)
- [../04-arquitetura.md](../04-arquitetura.md)
- [001-escolha-do-laravel.md](001-escolha-do-laravel.md)
