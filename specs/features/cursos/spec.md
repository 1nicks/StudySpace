# Especificação — Cursos

## 1. Identificação da funcionalidade

- **Nome:** Cursos
- **Módulo:** Organização acadêmica
- **Status da especificação:** Preliminar — escopo confirmado, regras pendentes de definição
- **Status de implementação:** Não implementada

## 2. Objetivo

Permitir o cadastro de diferentes cursos e a organização independente dos dados da plataforma por curso.

## 3. Contexto

Historicamente, os registros iniciais da plataforma estavam concentrados no curso de Sistemas de Informação. A decisão de produto estabelece que a plataforma deve permitir organização independente por curso, com cadastro de diferentes cursos e suas respectivas disciplinas, sem presumir que todos os estudantes pertençam ao mesmo curso.

Não existe modelo, tabela, rota ou tela de curso no repositório; apenas o esqueleto Laravel.

## 4. Problema que resolve

Evitar que a plataforma fique restrita a um único curso e permitir que cursos diferentes possuam suas próprias disciplinas e organização de dados.

## 5. Atores envolvidos

**Pendente de definição.** Não está definido quem cadastra e mantém cursos (por exemplo, administrador ou outro perfil).

## 6. Pré-condições

- Perfis e permissões definidos ([../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md)) para saber quem pode gerenciar cursos.
- Padrão de autenticação definido ([../../decisions/003-padrao-de-autenticacao.md](../../decisions/003-padrao-de-autenticacao.md)).

## 7. Requisitos funcionais

Confirmados como escopo:

- Permitir o cadastro de diferentes cursos.
- Permitir organização independente por curso.
- Permitir que cada curso possua suas respectivas disciplinas.

Demais requisitos: **Pendente de definição.** A especificar:

- atributos de um curso (nome, sigla, situação, descrição etc.);
- operações de consulta, edição, ativação/inativação e exclusão;
- regras de unicidade;
- relação de usuários e disciplinas com o curso;
- comportamento de cursos inativos ou com registros vinculados.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro (`pt_BR`).
- Validação de entradas, proteção CSRF, autorização e prevenção de XSS/SQL Injection.
- Persistência em MariaDB 11.4.12, InnoDB, `utf8mb4`, `utf8mb4_unicode_ci` ([../../05-banco-de-dados.md](../../05-banco-de-dados.md)).
- Identidade visual definida em [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).
- Demais requisitos: [../../01-requisitos.md](../../01-requisitos.md).

## 9. Regras de negócio

Confirmadas:

- **RN-01:** A plataforma deve permitir organização independente por curso, com cadastro de diferentes cursos e suas respectivas disciplinas.
- **RN-02:** Não se deve presumir que todos os estudantes pertencem ao mesmo curso.
- **RN-03:** O foco histórico inicial em Sistemas de Informação não limita a plataforma a um único curso.

Pendentes:

- O que significa exatamente "organização independente por curso" no modelo de dados e nas permissões (AMB-01).
- Se disciplinas podem ser compartilhadas entre cursos.
- Se um usuário pode pertencer a mais de um curso.
- Regras de exclusão e integridade.

Ver [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).

## 10. Fluxos principais

**Pendente de definição.** (Provável fluxo a especificar: cadastro de curso; consulta; vínculo de disciplinas.)

## 11. Fluxos alternativos

**Pendente de definição.**

## 12. Exceções e situações de erro

**Pendente de definição.** A cobrir, entre outros: curso duplicado, dados inválidos, tentativa de exclusão com registros vinculados, falta de permissão.

## 13. Permissões necessárias

**Pendente de definição.** Depende da matriz de perfis e permissões e de eventual escopo por curso.

## 14. Dados envolvidos

**Pendente de definição.** Não existe entidade de curso implementada. Não devem ser presumidos nomes de tabelas, colunas ou relacionamentos além do vínculo conceitual curso–disciplinas estabelecido em RN-01. Se houver vínculo com usuários, depende da definição da funcionalidade de usuários.

## 15. Critérios de aceitação

Preliminares (derivados das regras confirmadas; detalhamento pendente):

- É possível cadastrar mais de um curso de forma independente.
- O sistema não presume que os estudantes pertençam ao mesmo curso.
- Cursos diferentes mantêm suas respectivas disciplinas organizadas de forma independente.
- O foco em Sistemas de Informação não restringe o cadastro a esse curso.

Critérios de permissão, mensagens e validações: **Pendente de definição.**

## 16. Dependências

- autenticação e perfis/permissões;
- funcionalidade de disciplinas ([../disciplinas/spec.md](../disciplinas/spec.md));
- eventual vínculo com usuários ([../usuarios/spec.md](../usuarios/spec.md));
- indefinições registradas em [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).

## 17. Pendências de definição

- Atributos e regras de unicidade do curso.
- Operações permitidas (criar, listar, editar, ativar/inativar, excluir).
- Significado operacional de "organização independente por curso".
- Vínculo de disciplinas e usuários com cursos.
- Perfis autorizados e permissões.
