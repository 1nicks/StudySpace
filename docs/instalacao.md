# Instalação e Configuração do Ambiente

## 1. Pré-requisitos

| Ferramenta | Versão / observação |
|---|---|
| PHP | 8.4.29. O `composer.lock` tem pacotes que exigem 8.4.1 ou superior |
| Extensões PHP | Necessárias as exigidas pelo Laravel 13 e pelo driver de banco utilizado (`pdo_mysql`/MySQLnd) |
| Composer | Versão compatível com `composer.lock` |
| MariaDB | 11.4.12, charset `utf8mb4`, collation `utf8mb4_unicode_ci` |
| Node.js | 22, a mesma do GitHub Actions |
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

O `.env.example` já traz os valores do projeto. Copie-o e preencha as credenciais:

```sh
cp .env.example .env
```

No Prompt de Comando do Windows, use `copy .env.example .env`.

| Variável | Valor esperado |
|---|---|
| `APP_NAME` | `StudySpace` |
| `APP_ENV` | `local` |
| `APP_LOCALE` | `pt_BR` |
| `APP_FALLBACK_LOCALE` | `pt_BR` |
| `APP_FAKER_LOCALE` | `pt_BR` |
| `APP_TIMEZONE` | `America/Sao_Paulo` |
| `DB_CONNECTION` | `mariadb` |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` (padrão local) |
| `DB_DATABASE` | `studyspace` |
| `DB_USERNAME` / `DB_PASSWORD` | credenciais locais, não versionadas |
| `DB_CHARSET` | `utf8mb4` |
| `DB_COLLATION` | `utf8mb4_unicode_ci` |

Quem já tinha um `.env` precisa trocar `DB_CONNECTION=mysql` por `DB_CONNECTION=mariadb`. O valor `mysql` também funciona.

## 5. Chave da aplicação

```sh
php artisan key:generate
```

## 6. Migrations

```sh
php artisan migrate
```

As migrations criam as tabelas do Laravel e as tabelas `courses`, `subjects`, `materials`, `study_items` e `study_item_shares`. Nenhum dado é criado.

Depois, crie o primeiro administrador. O comando pergunta nome, e-mail e senha:

```sh
php artisan studyspace:criar-admin
```

Opcionalmente, cadastre Sistemas de Informação com as disciplinas da matriz da Unoeste. O comando pode ser repetido sem duplicar nada:

```sh
php artisan studyspace:cadastrar-grade sistemas-de-informacao
```

## 7. Dependências frontend e build

O projeto possui `.npmrc` com `ignore-scripts=true`:

```sh
npm install
npm run build
```

Para desenvolvimento da interface, `npm run dev` inicia o Vite.

O build é obrigatório antes de abrir a aplicação, porque as telas usam os arquivos gerados em `public/build`.

## 8. Execução local

```sh
php artisan serve
```

Endereço padrão: `http://localhost:8000` (conforme `APP_URL` do `.env`). Entre com o administrador e cadastre o primeiro curso. O cadastro de estudantes só abre quando existe um curso ativo.

No ambiente local, os e-mails de redefinição de senha e de confirmação não são enviados. Os links ficam em `storage/logs/laravel.log`.

### 8.1 Tamanho dos arquivos dos materiais

O StudySpace aceita arquivos de até 20 MB, mas o PHP vem limitado a 2 MB. O formulário mostra o limite que vale na máquina. Para chegar aos 20 MB, abra o arquivo indicado por `php --ini`, altere estas linhas e reinicie o `php artisan serve`:

```ini
upload_max_filesize = 20M
post_max_size = 25M
```

## 9. Testes

```sh
composer test
```

ou

```sh
php artisan test
```

Na máquina local, os testes usam SQLite em memória e não tocam no banco `studyspace`. É preciso ter rodado `npm run build` antes. O GitHub Actions executa a mesma suíte em MariaDB 11.4.12.

## 10. Pendências de instalação

- Eventual script de provisionamento do banco.
- `AGENTS.md` menciona `laravel/boost`, que não está instalado. A instalação não deve ser feita sem decisão aprovada.
