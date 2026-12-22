# StudySpace — Arquitetura

## 1. Tecnologias definidas

Decisões já estabelecidas para o projeto:

| Camada | Tecnologia | Versão / padrão |
|---|---|---|
| Linguagem backend | PHP | 8.4.29 |
| Framework | Laravel | 13 |
| Gerenciador de dependências PHP | Composer | — |
| Banco de dados | MariaDB | 11.4.12 |
| Mecanismo de armazenamento | InnoDB | — |
| Charset / Collation | `utf8mb4` / `utf8mb4_unicode_ci` | — |
| Interface | Laravel Blade | — |
| Estilização | Bootstrap 5 | — |
| JavaScript | JavaScript | — |
| Biblioteca JavaScript | jQuery | 4.x |
| Estilos | CSS3 | — |
| Compilação de recursos | Vite | — |
| Controle de versão | Git | — |
| Arquitetura de aplicação | MVC | — |

## 2. Estado real do repositório

### 2.1 Estrutura observada

```
app/
  Http/Controllers/Controller.php      (classe base abstrata, vazia)
  Models/User.php                      (modelo padrão Laravel)
  Providers/AppServiceProvider.php     (padrão, sem lógica)
bootstrap/
  app.php                              (rotas web, console e health /up)
  providers.php
config/                                (configurações padrão do Laravel 13)
database/
  factories/UserFactory.php
  migrations/                          (3 migrations padrão do Laravel)
  seeders/DatabaseSeeder.php
public/
resources/
  css/app.css                          (Tailwind CSS 4)
  js/app.js                            (vazio)
  views/welcome.blade.php              (página inicial padrão do Laravel)
routes/
  web.php                              (apenas GET / -> view welcome)
  console.php                          (comando inspire padrão)
specs/                                 (documentação de especificação)
docs/                                  (documentação técnica)
.claude/rules/                         (regras para agentes)
tests/
  Feature/ExampleTest.php
  Unit/ExampleTest.php
```

### 2.2 Versões identificadas no código

| Item | Observação |
|---|---|
| `composer.json` — `php` | `^8.3` (compatível com o PHP 8.4.29 definido, porém não fixa a versão) |
| `composer.json` — `laravel/framework` | `^13.17` |
| `package.json` — `vite` | `^8.0.0` |
| `package.json` — `tailwindcss` | `^4.0.0` |
| `package.json` — `@tailwindcss/vite` | `^4.0.0` |
| `composer.json` (dev) — `phpunit/phpunit` | `^12.5.12` |
| `composer.json` (dev) | `laravel/pail`, `laravel/pao`, `laravel/pint`, `collision`, `mockery`, `fakerphp/faker` |
| `phpunit.xml` | Suítes `Unit` e `Feature`; banco de teste `sqlite` em memória |
| `.env` local | `APP_NAME=StudySpace`, `APP_LOCALE=pt_BR`, `APP_TIMEZONE=America/Sao_Paulo`, `DB_CONNECTION=mysql`, `DB_DATABASE=studyspace`, `DB_CHARSET=utf8mb4`, `DB_COLLATION=utf8mb4_unicode_ci` |

### 2.3 Rotas e fluxo de requisição

- `GET /` → closure que retorna `view('welcome')`.
- `GET /up` → verificação de integridade registrada por `withRouting(health: '/up')` em `bootstrap/app.php`.
- Sem middleware customizado, sem rotas de API, sem rotas nomeadas além das padrão do framework.
- Não há controladores, Form Requests, Policies, serviços, jobs ou eventos de domínio.

### 2.4 Autenticação

Apenas configuração padrão do Laravel (`config/auth.php`, guard `web`/session). Não há fluxo de autenticação implementado. Ver [decisions/003-padrao-de-autenticacao.md](decisions/003-padrao-de-autenticacao.md).

### 2.5 Documentação e assets

- `README.md` e `AGENTS.md` ainda contêm conteúdo padrão em inglês do esqueleto Laravel e do Laravel Boost.
- `CLAUDE.md` contém as instruções do StudySpace em português.
- `vite.config.js` usa plugin Laravel + Tailwind e fontes Bunny (`Instrument Sans`).
- `resources/views/welcome.blade.php` é a página padrão do Laravel (aproximadamente 72 KB, com CSS Tailwind embutido como fallback).

## 3. Divergências identificadas

Registradas para análise; não foram corrigidas.

| Código | Divergência | Evidência | Documentos afetados |
|---|---|---|---|
| DIV-01 | Frontend definido como Bootstrap 5 + jQuery 4.x + CSS3, mas o projeto instala e configura Tailwind CSS 4. Não há Bootstrap nem jQuery em `package.json`; `resources/js/app.js` está vazio e `resources/css/app.css` importa Tailwind. | `package.json`, `resources/css/app.css`, `vite.config.js` | Este documento, [06-interface-e-identidade-visual.md](06-interface-e-identidade-visual.md), [.claude/rules/frontend.md](../.claude/rules/frontend.md) |
| DIV-02 | A página inicial (`welcome.blade.php`) é a página padrão do Laravel, com identidade visual do framework e textos em inglês; não aplica a identidade visual nem o idioma do StudySpace. | `resources/views/welcome.blade.php` | [06-interface-e-identidade-visual.md](06-interface-e-identidade-visual.md) |
| DIV-03 | `config/app.php` define `'timezone' => 'UTC'` fixo, enquanto `.env` define `APP_TIMEZONE=America/Sao_Paulo`. O valor do `.env` não é lido pelo arquivo de configuração. | `config/app.php`, `.env` | [01-requisitos.md](01-requisitos.md) |
| DIV-04 | `.env` define `APP_LOCALE=pt_BR`, mas os padrões de `config/app.php` são `en`, e `.env.example` está em inglês (`APP_NAME=Laravel`, `APP_LOCALE=en`, `DB_CONNECTION=sqlite`). | `config/app.php`, `.env.example` | [docs/instalacao.md](../docs/instalacao.md) |
| DIV-05 | Testes usam SQLite em memória (`phpunit.xml`), enquanto a regra do projeto exige que o ambiente local mantenha a mesma versão do banco de produção (MariaDB 11.4.12). | `phpunit.xml`, `CLAUDE.md` | [.claude/rules/tests.md](../.claude/rules/tests.md), [05-banco-de-dados.md](05-banco-de-dados.md) |
| DIV-06 | Banco definido como MariaDB 11.4.12, porém `.env` usa `DB_CONNECTION=mysql`; `config/database.php` possui a conexão `mariadb` disponível, não utilizada. | `.env`, `config/database.php` | [05-banco-de-dados.md](05-banco-de-dados.md) |
| DIV-07 | `composer.json` exige PHP `^8.3`, não fixando PHP 8.4.29; o pacote `laravel/boost` instruído em `AGENTS.md` não está instalado. | `composer.json`, `AGENTS.md` | Este documento |
| DIV-08 | `CLAUDE.md` cita `CHANGELOG.md` na raiz, mas o changelog está em `docs/changelog.md`. | `CLAUDE.md`, `docs/changelog.md` | [docs/changelog.md](../docs/changelog.md) |
| DIV-09 | `CLAUDE.md` menciona PHPUnit/Pest, mas apenas PHPUnit está instalado. | `composer.json`, `CLAUDE.md` | [.claude/rules/tests.md](../.claude/rules/tests.md) |
| DIV-10 | `resources/css/app.css` e `vite.config.js` configuram a fonte `Instrument Sans`, não definida na identidade visual do StudySpace. | `vite.config.js`, `resources/css/app.css` | [06-interface-e-identidade-visual.md](06-interface-e-identidade-visual.md) |

## 4. Padrões arquiteturais definidos

- Respeitar as convenções oficiais do Laravel.
- Controladores objetivos; regras de negócio em classes apropriadas.
- Form Requests para validação quando necessário.
- Policies para autorização.
- Eloquent ORM para persistência.
- Migrations para alterações estruturais.
- Componentes Blade reutilizáveis.
- Evitar duplicação e abstrações desnecessárias.
- Não modificar arquivos internos do Laravel ou dependências sem necessidade justificada.
- Não introduzir novas tecnologias ou dependências sem justificativa técnica.

Detalhamento operacional em [.claude/rules/backend.md](../.claude/rules/backend.md) e [.claude/rules/frontend.md](../.claude/rules/frontend.md).

## 5. Decisões relacionadas

- [decisions/001-escolha-do-laravel.md](decisions/001-escolha-do-laravel.md)
- [decisions/002-escolha-do-mariadb.md](decisions/002-escolha-do-mariadb.md)
- [decisions/003-padrao-de-autenticacao.md](decisions/003-padrao-de-autenticacao.md)
- [decisions/004-organizacao-das-funcionalidades.md](decisions/004-organizacao-das-funcionalidades.md)

## 6. Pendências de definição

- Estratégia para reconciliar DIV-01 (Tailwind x Bootstrap/jQuery).
- Arquitetura de módulos/domínios das funcionalidades futuras.
- Estratégia de autenticação e autorização.
- Política de deploy e ambientes (ver [docs/implantacao.md](../docs/implantacao.md)).
- Definição de camada de serviços/ações para regras de negócio (não há padrão específico além das convenções do Laravel).
