# Especificação — Autenticação

## 1. Identificação da funcionalidade

- **Nome:** Autenticação
- **Módulo:** Acesso à plataforma
- **Status da especificação:** Preliminar — escopo confirmado, regras pendentes de definição
- **Status de implementação:** Não implementada
- **Decisão relacionada:** [../../decisions/003-padrao-de-autenticacao.md](../../decisions/003-padrao-de-autenticacao.md) (pendente de definição)

## 2. Objetivo

Permitir que usuários acessem a plataforma StudySpace de forma autenticada, conforme o padrão de autenticação a ser definido.

## 3. Contexto

O projeto possui apenas a estrutura padrão do Laravel: modelo `User`, tabelas `users`, `password_reset_tokens` e `sessions`, guard `web` com driver `session` em `config/auth.php`. Não existem rotas, controladores, telas ou pacotes de autenticação. A página inicial padrão referencia rotas `login` e `register` que não existem.

## 4. Problema que resolve

Permitir identificar o usuário da plataforma e restringir o acesso a áreas e funcionalidades protegidas.

## 5. Atores envolvidos

**Pendente de definição.** Não foram definidos perfis nem se o cadastro será feito pelo próprio usuário ou por administrador.

## 6. Pré-condições

- Padrão de autenticação definido e aprovado ([../../decisions/003-padrao-de-autenticacao.md](../../decisions/003-padrao-de-autenticacao.md)).
- Regras de perfis e permissões definidas ([../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md)).

## 7. Requisitos funcionais

**Pendente de definição.**

Itens que precisam ser especificados:

- cadastro de usuário (auto-cadastro ou criação administrativa);
- login e logout;
- recuperação e redefinição de senha;
- verificação de e-mail (se obrigatória);
- opção "lembrar-me" (se existir);
- tratamento de sessão expirada;
- vínculo do usuário autenticado com curso e perfil.

## 8. Requisitos não funcionais

- Interface em português brasileiro (`pt_BR`).
- Segurança: validar entradas, preservar proteção CSRF, proteger senhas, não expor credenciais, prevenir XSS/SQL Injection.
- Utilizar autenticação e autorização adequadas, sem desativar mecanismos de segurança.
- Seguir a identidade visual definida em [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md) quando houver telas.
- Demais requisitos não funcionais: ver [../../01-requisitos.md](../../01-requisitos.md).

## 9. Regras de negócio

**Pendente de definição.**

Não há regras de negócio de autenticação definidas. Em particular:

- política de senha;
- bloqueio por tentativas;
- validade de sessão;
- obrigatoriedade de verificação de e-mail;
- se todo usuário autenticado precisa de curso e/ou perfil vinculado.

## 10. Fluxos principais

**Pendente de definição.**

## 11. Fluxos alternativos

**Pendente de definição.**

## 12. Exceções e situações de erro

**Pendente de definição.**

Itens a cobrir quando especificados: credenciais inválidas, usuário bloqueado ou inativo, sessão expirada, e-mail já cadastrado, falha no envio de e-mail.

## 13. Permissões necessárias

**Pendente de definição.** Depende de [../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md).

## 14. Dados envolvidos

Estrutura existente no esqueleto Laravel:

- `users`: `id`, `name`, `email` (único), `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`.
- `password_reset_tokens`: `email` (chave primária), `token`, `created_at`.
- `sessions`: `id`, `user_id` (indexado, sem chave estrangeira declarada), `ip_address`, `user_agent`, `payload`, `last_activity`.

Novos campos ou tabelas: **Pendente de definição.** Ver [../../05-banco-de-dados.md](../../05-banco-de-dados.md).

## 15. Critérios de aceitação

**Pendente de definição.** Serão derivados da especificação de regras e dos casos em [test-cases.md](test-cases.md).

Critérios gerais já aplicáveis:

- interface e mensagens em português brasileiro;
- entradas validadas e proteção CSRF preservada;
- permissões validadas conforme matriz a ser definida.

## 16. Dependências

- decisão sobre padrão de autenticação (DEC-003);
- perfis e permissões;
- modelo de usuário e vínculo com curso (se aplicável);
- identidade visual para telas.

## 17. Pendências de definição

- Mecanismo adotado (starter kit ou implementação própria).
- Fluxo de cadastro, login, logout, recuperação de senha e verificação de e-mail.
- Política de senha e de sessão.
- Perfis, permissões e vínculos exigidos do usuário autenticado.
