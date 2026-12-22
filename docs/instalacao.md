# Instalação e Configuração do Ambiente

## 1. Pré-requisitos

| Ferramenta | Versão / observação |
|---|---|
| PHP | 8.4.29 (definido no projeto). `composer.json` exige `^8.3` |
| Extensões PHP | Necessárias as exigidas pelo Laravel 13 e pelo driver de banco utilizado (`pdo_mysql`/MySQLnd) |
| Composer | Versão compatível com `composer.lock` |
| MariaDB | 11.4.12, charset `utf8mb4`, collation `utf8mb4_unicode_ci` |
| Node.js | Versão compatível com Vite 8 — versão exata **pendente de definição** |
| Git | Qualquer versão recente |

Não há Dockerfile, script de provisionamento ou automação de instalação de banco no repositório.

## 2. Obter o projeto

Clonar o repositório Git do StudySpace e acessar a pasta raiz.

## 3. Dependências PHP

Instalar as dependências declaradas no `composer.lock`:

```sh
composer install
```

## 4. Banco de dados

1. Criar um banco vazio denominado `studyspace` no MariaDB 11.4.12, com `utf8mb4` e `utf8mb4_unicode_ci`.
2. Definir as credenciais locais no arquivo `.env`.

**Atenção:** o `.env.example` do repositório ainda é o padrão do Laravel (`DB_CONNECTION=sqlite`, `APP_NAME=Laravel`, `APP_LOCALE=en`, sem `APP_TIMEZONE`). Ele está divergente das decisões do projeto (DIV-04 e DIV-05 em [../specs/04-arquitetura.md](../specs/04-arquitetura.md)). Ao configurar um ambiente novo, ajustar o `.env` conforme abaixo; a correção do `.env.example` está pendente de definição.

Configuração esperada no `.env` local (sem versionar credenciais reais):

| Variável | Valor esperado |
|---|---|
| `APP_NAME` | `StudySpace` |
| `APP_ENV` | `local` |
| `APP_LOCALE` | `pt_BR` |
| `APP_FALLBACK_LOCALE` | `pt_BR` |
| `APP_FAKER_LOCALE` | `pt_BR` |
| `APP_TIMEZONE` | `America/Sao_Paulo` |
| `DB_CONNECTION` | `mysql` (valor atual do `.env` local) ou `mariadb` — escolha pendente (DIV-06) |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` (padrão local) |
| `DB_DATABASE` | `studyspace` |
| `DB_USERNAME` / `DB_PASSWORD` | credenciais locais, não versionadas |
| `DB_CHARSET` | `utf8mb4` |
| `DB_COLLATION` | `utf8mb4_unicode_ci` |

Observação: `config/app.php` mantém `'timezone' => 'UTC'` fixo, não lendo `APP_TIMEZONE` (DIV-03). O valor em `.env` não altera o fuso efetivo enquanto essa configuração não for revista; a correção está pendente de autorização.

## 5. Chave da aplicação

```sh
php artisan key:generate
```

## 6. Migrations

```sh
php artisan migrate
```

As migrations atuais criam apenas as tabelas padrão do Laravel (`users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`). Não existem tabelas de domínio do StudySpace. O `DatabaseSeeder` padrão cria um usuário de teste; existe também script `composer run setup` que executa instalação, chave, migrations, dependências Node e build.

## 7. Dependências frontend e build

O projeto possui `.npmrc` com `ignore-scripts=true`:

```sh
npm install
npm run build
```

Para desenvolvimento da interface, `npm run dev` inicia o Vite.

**Atenção:** o `package.json` atual contém apenas Tailwind CSS 4, Vite 8 e plugins do Laravel. Bootstrap 5 e jQuery 4.x (definidos para o projeto) não estão instalados — ver DIV-01 em [../specs/04-arquitetura.md](../specs/04-arquitetura.md).

## 8. Execução local

```sh
php artisan serve
```

Endereço padrão: `http://localhost:8000` (conforme `APP_URL` do `.env`). A rota `/` exibe a página inicial padrão do Laravel.

## 9. Testes

```sh
composer test
```

ou

```sh
php artisan test
```

Observação: os testes usam SQLite em memória (`phpunit.xml`), divergente da paridade com MariaDB definida para o projeto (DIV-05). Não alterar a configuração sem decisão.

## 10. Pendências de instalação

- Correção do `.env.example` para refletir o projeto (`pt_BR`, MariaDB, `APP_TIMEZONE`).
- Definição da versão de Node.js suportada.
- Definição entre conexão `mysql` ou `mariadb`.
- Reconciliação da stack de frontend (Bootstrap 5/jQuery 4.x x Tailwind).
- Eventual script de provisionamento do banco.
- `AGENTS.md` menciona `laravel/boost`, que não está instalado; instalação não deve ser feita sem decisão aprovada.
