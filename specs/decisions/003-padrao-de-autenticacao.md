# DEC-003 — Padrão de autenticação

## 1. Identificador

DEC-003

## 2. Título

Padrão de autenticação da plataforma

## 3. Contexto

O projeto possui apenas a estrutura padrão de autenticação do Laravel: modelo `User`, tabelas `users`, `password_reset_tokens` e `sessions`, e o guard `web` com driver `session` em `config/auth.php`. Não há rotas, controladores, telas ou pacotes de autenticação instalados. A página inicial padrão referencia rotas `login`/`register` que não existem.

## 4. Decisão tomada

**Pendente de definição.**

Nenhuma decisão foi registrada sobre o padrão de autenticação. Este documento existe como registro da pendência e não deve ser interpretado como decisão tomada.

## 5. Justificativa

Não aplicável enquanto pendente.

## 6. Consequências

Enquanto a decisão não for tomada:

- não é possível implementar cadastro, login, logout, recuperação de senha ou verificação de e-mail;
- qualquer funcionalidade que dependa de usuário autenticado permanece bloqueada;
- não devem ser instalados kits de autenticação ou pacotes relacionados sem definição e aprovação.

Itens que precisam ser definidos:

- mecanismo adotado (starter kit oficial do Laravel ou implementação própria);
- fluxo de cadastro (auto-cadastro ou criação por administrador);
- fluxo de login e logout;
- recuperação e redefinição de senha;
- verificação de e-mail (obrigatória ou não);
- regras de sessão e "lembrar-me";
- vínculo do usuário autenticado com curso e perfil/permissões;
- política de senha e bloqueio por tentativas.

## 7. Referências

- [../03-perfis-e-permissoes.md](../03-perfis-e-permissoes.md)
- [../04-arquitetura.md](../04-arquitetura.md)
- [../02-regras-de-negocio.md](../02-regras-de-negocio.md)
