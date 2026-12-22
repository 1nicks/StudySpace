# Regras de Testes

## 1. Ferramentas e configuração existentes

- PHPUnit `^12.5.12` (`composer.json`)
- Configuração em `phpunit.xml` com suítes `Unit` (`tests/Unit`) e `Feature` (`tests/Feature`)
- Classe base `tests/TestCase.php`
- Pest está mencionado em `CLAUDE.md`, porém **não está instalado**; a configuração existente é PHPUnit (DIV-09 em [../../specs/04-arquitetura.md](../../specs/04-arquitetura.md))
- Execução: `composer test` ou `php artisan test`

## 2. Ambiente de teste

- `phpunit.xml` define `APP_ENV=testing`, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`, `BCRYPT_ROUNDS=4`.
- **Divergência (DIV-05):** a regra do projeto exige que o ambiente local mantenha a mesma versão do banco de produção (MariaDB 11.4.12), mas os testes usam SQLite em memória. A definição de como os testes de banco serão executados está **pendente de decisão**. Não alterar `phpunit.xml` sem autorização.

## 3. O que deve ser testado

- Regras de negócio (Unit quando isoladas; Feature quando envolvem banco/HTTP).
- Permissões e autorizações.
- Fluxos principais, cenários alternativos e situações excepcionais.
- Validações de entrada e respostas de erro.
- Rotas e comportamentos implementados.

## 4. Padrões

- Cada teste deve validar um comportamento identificável.
- Utilizar nomes descritivos, em português quando possível, sem abreviações obscuras.
- Não depender da ordem de execução dos testes.
- Utilize factories/seeders apenas para preparar dados do cenário; não depender de dados de produção.
- Para testes com banco, aplicar migrations no ambiente de teste conforme a estratégia que for definida.
- Não expor credenciais reais em testes.

## 5. Processo

- Criar testes para toda funcionalidade implementada.
- Validar permissões e autorizações.
- Testar cenários alternativos e situações excepcionais.
- Executar os testes após alterações.
- Nunca remover ou enfraquecer testes apenas para obter aprovação.
- Verificar os critérios de aceitação da especificação antes de concluir uma funcionalidade.
- Registrar os casos de teste em `specs/features/<funcionalidade>/test-cases.md`.

## 6. Estado atual

Existem apenas os testes de exemplo padrão do Laravel:

- `tests/Unit/ExampleTest.php` — asserção trivial.
- `tests/Feature/ExampleTest.php` — verifica que `GET /` retorna HTTP 200.

Não há testes de regras de negócio ou de permissões, pois nenhuma funcionalidade de domínio foi implementada.
