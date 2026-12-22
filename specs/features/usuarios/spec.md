# Especificação — Usuários

## 1. Identificação da funcionalidade

- **Nome:** Usuários
- **Módulo:** Cadastro e gestão de usuários
- **Status da especificação:** Preliminar — escopo confirmado, regras pendentes de definição
- **Status de implementação:** Não implementada (existe apenas o modelo `User` padrão do Laravel)

## 2. Objetivo

Gerenciar os usuários da plataforma StudySpace, incluindo seu cadastro e seu vínculo acadêmico/perfil.

## 3. Contexto

O repositório contém apenas o modelo `User` padrão do Laravel e a migration `users` (`name`, `email`, `password`, `email_verified_at`, `remember_token`, timestamps). Não há rotas, controladores, telas, perfis ou vínculo com curso. O seeder padrão cria um usuário de teste, sem valor de negócio.

## 4. Problema que resolve

Identificar e gerenciar os estudantes universitários e demais usuários da plataforma, respeitando a possibilidade de pertencerem a cursos diferentes.

## 5. Atores envolvidos

**Pendente de definição.** A definir se haverá administrador, estudante e outros perfis, e quem gerencia usuários.

## 6. Pré-condições

- Padrão de autenticação definido ([../../decisions/003-padrao-de-autenticacao.md](../../decisions/003-padrao-de-autenticacao.md)).
- Perfis e permissões definidos ([../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md)).
- Regras de cursos definidas para eventual vínculo ([../cursos/spec.md](../cursos/spec.md)).

## 7. Requisitos funcionais

Escopo declarado: gerenciamento de usuários da plataforma.

**Pendente de definição.** A especificar:

- quem pode cadastrar usuários (auto-cadastro ou administração);
- dados obrigatórios do usuário;
- operações de consulta, edição, inativação e exclusão;
- atribuição de perfil/permissões;
- vínculo com um ou mais cursos;
- regras de privacidade e visibilidade de dados pessoais.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro (`pt_BR`).
- Validação de entradas, proteção CSRF, autorização e prevenção de XSS/SQL Injection.
- Proteção de dados pessoais e credenciais; senhas armazenadas com hash (o modelo `User` já aplica cast `hashed` e oculta `password` e `remember_token`).
- Persistência em MariaDB 11.4.12, InnoDB, `utf8mb4`, `utf8mb4_unicode_ci`.
- Identidade visual definida em [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).
- Demais requisitos: [../../01-requisitos.md](../../01-requisitos.md).

## 9. Regras de negócio

Confirmadas:

- **RN-02:** Não se deve presumir que todos os estudantes pertencem ao mesmo curso.
- **RN-03:** O foco histórico em Sistemas de Informação não limita a plataforma a um único curso.
- Exclusão de dados existentes exige autorização (RN-06).

Pendentes:

- Se o usuário pode pertencer a mais de um curso (AMB-01).
- Regras de unicidade de e-mail.
- Regras de inativação/exclusão de usuários.
- Regras de perfis e permissões (AMB-03).
- Tratamento de dados pessoais.

Ver [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).

## 10. Fluxos principais

**Pendente de definição.**

## 11. Fluxos alternativos

**Pendente de definição.**

## 12. Exceções e situações de erro

**Pendente de definição.** A cobrir, entre outros: e-mail duplicado, dados inválidos, tentativa de operação sem permissão, exclusão de usuário com registros vinculados.

## 13. Permissões necessárias

**Pendente de definição.** Não há perfis ou permissões implementados. Ver [../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md).

## 14. Dados envolvidos

Estrutura existente (`users`):

| Coluna | Observação |
|---|---|
| `id` | chave primária |
| `name` | obrigatório |
| `email` | obrigatório, único |
| `email_verified_at` | nulo permitido |
| `password` | obrigatório, hash |
| `remember_token` | nulo permitido |
| `created_at`, `updated_at` | timestamps |

Campos adicionais (perfil, vínculo com curso, situação etc.): **Pendente de definição.**

## 15. Critérios de aceitação

Preliminares:

- O sistema não presume que o usuário pertence ao mesmo curso que os demais.
- Acesso a dados e operações de usuário respeita as permissões definidas.
- Senhas e tokens não são expostos.

Critérios completos: **Pendente de definição.**

## 16. Dependências

- decisão de padrão de autenticação (DEC-003);
- perfis e permissões;
- funcionalidade de cursos ([../cursos/spec.md](../cursos/spec.md));
- indefinições de [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).

## 17. Pendências de definição

- Origem do cadastro e quem gerencia usuários.
- Atributos adicionais e regra de vínculo com cursos.
- Perfis/permissões e operações permitidas.
- Regras de inativação/exclusão e tratamento de dados pessoais.
