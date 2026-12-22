# DEC-001 — Escolha do Laravel

## 1. Identificador

DEC-001

## 2. Título

Escolha do Laravel como framework da aplicação

## 3. Contexto

O StudySpace é uma plataforma educacional web para estudantes universitários. Na definição do projeto, foi estabelecido um conjunto tecnológico para o backend e para a interface. O repositório foi criado a partir do esqueleto do Laravel, com PHP, Composer, arquitetura MVC e templates Blade.

## 4. Decisão tomada

Adotar como base da aplicação:

- PHP 8.4.29;
- Laravel 13;
- Composer como gerenciador de dependências PHP;
- arquitetura MVC;
- Laravel Blade para interface;
- Vite para compilação de recursos.

**Status:** confirmada (decisão já estabelecida nas instruções do projeto).

## 5. Justificativa

A decisão já estava estabelecida antes da documentação, não havendo registro textual de alternativas avaliadas. A fundamentação histórica detalhada está **pendente de detalhamento**.

## 6. Consequências

- A aplicação segue as convenções oficiais do Laravel: Eloquent ORM, migrations, Form Requests, Policies e componentes Blade.
- `composer.json` declara `php: ^8.3` e `laravel/framework: ^13.17`, compatíveis com PHP 8.4.29, porém sem fixar exatamente a versão definida (ver DIV-07 em [../04-arquitetura.md](../04-arquitetura.md)).
- O diretório `app/` contém apenas o modelo `User` padrão, a classe base de controlador e o `AppServiceProvider`; não há funcionalidades de negócio implementadas.
- `AGENTS.md` ainda contém instruções padrão do Laravel Boost, cujo pacote `laravel/boost` não está instalado em `composer.json` (DIV-07).
- Novas tecnologias ou dependências não devem ser introduzidas sem justificativa técnica.

## 7. Referências

- [../04-arquitetura.md](../04-arquitetura.md)
- [002-escolha-do-mariadb.md](002-escolha-do-mariadb.md)
- [004-organizacao-das-funcionalidades.md](004-organizacao-das-funcionalidades.md)
