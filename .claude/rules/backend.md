# Regras de Backend

## 1. Tecnologias

- PHP 8.4.29
- Laravel 13
- Composer
- Arquitetura MVC
- Eloquent ORM
- PHPUnit 12.x (configuração existente em `phpunit.xml`)

Não introduzir novas tecnologias ou dependências sem justificativa técnica aprovada. Ver [../../specs/04-arquitetura.md](../../specs/04-arquitetura.md) e [../../specs/decisions/001-escolha-do-laravel.md](../../specs/decisions/001-escolha-do-laravel.md).

## 2. Processo obrigatório

Antes de implementar qualquer funcionalidade:

1. Consultar as especificações em `specs/`.
2. Identificar regras de negócio, dependências, ambiguidades e contradições.
3. Criar ou atualizar a especificação da funcionalidade em `specs/features/<funcionalidade>/spec.md`.
4. Preparar o plano técnico em `plan.md`.
5. Solicitar aprovação para decisões relevantes de produto ou arquitetura.
6. Só então implementar, testar, revisar e documentar.

Nunca inventar regras de negócio, funcionalidades ou comportamentos. Quando faltar informação, registrar como **Pendente de definição** ou perguntar.

## 3. Estrutura e responsabilidades

- Respeitar as convenções oficiais do Laravel.
- Manter controladores objetivos (receber requisição, delegar, responder).
- Colocar regras de negócio em classes apropriadas, sem concentrá-las em controladores ou modelos.
- Utilizar Form Requests para validação quando necessário.
- Utilizar Policies para autorização.
- Utilizar Eloquent ORM para persistência.
- Utilizar migrations para alterações no banco de dados.
- Manter componentes Blade reutilizáveis.
- Evitar duplicação e abstrações desnecessárias.
- Não modificar arquivos internos do Laravel (`vendor/`) ou dependências sem necessidade justificada.
- Não realizar refatorações não relacionadas ao escopo solicitado.

## 4. Idioma e localização

- Código e identificadores seguem as convenções do Laravel (inglês técnico).
- Interfaces, mensagens ao usuário e documentação em português brasileiro.
- Localidade `pt_BR`, fuso `America/Sao_Paulo`, datas DD/MM/AAAA, horários 24 h, valores em R$.
- `config/app.php` lê `APP_TIMEZONE` e usa `America/Sao_Paulo` como padrão.

## 5. Segurança

- Validar todas as entradas.
- Preservar a proteção CSRF.
- Implementar autenticação e autorização adequadas.
- Prevenir SQL Injection e XSS.
- Nunca expor credenciais, chaves ou dados sensíveis.
- Não desativar mecanismos de segurança para contornar problemas.
- Não commitar `.env`.
- Exclusão de dados existentes exige autorização.

## 6. Dados e transações

- Seguir [database.md](database.md).
- Utilizar transações quando uma operação envolver múltiplas escritas dependentes.
- Nunca alterar ou excluir dados sem autorização.

## 7. Testes

- Toda regra de negócio deve ter teste.
- Permissões e autorizações devem ser testadas.
- Seguir [tests.md](tests.md).

## 8. Documentação

- Atualizar `specs/` quando requisitos ou decisões mudarem.
- Registrar alterações relevantes em [../../docs/changelog.md](../../docs/changelog.md).
- A documentação deve refletir o comportamento efetivamente implementado.
- Não duplicar conteúdo: referenciar o documento oficial.

## 9. Estado atual

- Autenticação, conta, usuários, cursos, disciplinas, progresso do estudante, materiais padrão e materiais pessoais estão implementados. A estrutura está em [../../specs/04-arquitetura.md](../../specs/04-arquitetura.md).
- `AGENTS.md` contém instrução de instalar `laravel/boost`, que não consta em `composer.json`. Não executar sem decisão (DIV-07).
