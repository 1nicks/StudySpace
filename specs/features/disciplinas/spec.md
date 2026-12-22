# Especificação — Disciplinas

## 1. Identificação da funcionalidade

- **Nome:** Disciplinas
- **Módulo:** Organização acadêmica
- **Status da especificação:** Preliminar — escopo confirmado, regras pendentes de definição
- **Status de implementação:** Não implementada

## 2. Objetivo

Permitir o cadastro e a organização de disciplinas, cada uma vinculada ao seu respectivo curso.

## 3. Contexto

As instruções do projeto estabelecem que a plataforma deve permitir "o cadastro de diferentes cursos e suas respectivas disciplinas", com organização independente por curso. Não existe modelo, tabela, rota ou tela de disciplina no repositório; apenas o esqueleto Laravel.

## 4. Problema que resolve

Organizar as disciplinas de acordo com os cursos aos quais pertencem, evitando que toda a plataforma fique concentrada nas disciplinas de um único curso (historicamente, Sistemas de Informação).

## 5. Atores envolvidos

**Pendente de definição.** Não está definido quem cadastra e mantém disciplinas.

## 6. Pré-condições

- Cursos cadastrados e regras de curso definidas ([../cursos/spec.md](../cursos/spec.md)).
- Autenticação e permissões definidas ([../../decisions/003-padrao-de-autenticacao.md](../../decisions/003-padrao-de-autenticacao.md), [../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md)).

## 7. Requisitos funcionais

Confirmado como escopo:

- Permitir o cadastro de disciplinas vinculadas aos respectivos cursos, com organização independente por curso.

Demais requisitos: **Pendente de definição.** A especificar:

- atributos da disciplina (nome, código, período/semestre, carga horária, descrição etc.);
- operações de consulta, edição, ativação/inativação e exclusão;
- regras de unicidade (por curso ou global);
- possibilidade de uma disciplina pertencer a mais de um curso;
- pré-requisitos entre disciplinas;
- relação com conteúdos e recursos de estudo.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro (`pt_BR`).
- Validação de entradas, proteção CSRF, autorização e prevenção de XSS/SQL Injection.
- Persistência em MariaDB 11.4.12, InnoDB, `utf8mb4`, `utf8mb4_unicode_ci` ([../../05-banco-de-dados.md](../../05-banco-de-dados.md)).
- Identidade visual definida em [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).
- Demais requisitos: [../../01-requisitos.md](../../01-requisitos.md).

## 9. Regras de negócio

Confirmadas:

- Existe vínculo entre disciplina e seu respectivo curso (RN-01).
- A organização deve ser independente por curso, sem presumir curso único (RN-01 a RN-03).

Pendentes:

- Se uma disciplina pode ser compartilhada entre cursos.
- Se existe unicidade de nome/código por curso ou global.
- Regras de exclusão e integridade com cursos e conteúdos.
- O que ocorre com disciplinas de curso inativo.

Ver [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).

## 10. Fluxos principais

**Pendente de definição.**

## 11. Fluxos alternativos

**Pendente de definição.**

## 12. Exceções e situações de erro

**Pendente de definição.** A cobrir, entre outros: curso inexistente, dados inválidos, duplicidade, exclusão com registros vinculados, falta de permissão.

## 13. Permissões necessárias

**Pendente de definição.** Depende da matriz de perfis/permissões e de eventual escopo por curso.

## 14. Dados envolvidos

**Pendente de definição.** Não existe entidade de disciplina implementada. É confirmado apenas o vínculo conceitual com curso. Não presumir tabelas, colunas ou relacionamentos adicionais.

## 15. Critérios de aceitação

Preliminares:

- É possível cadastrar disciplinas vinculadas ao respectivo curso.
- Disciplinas de cursos diferentes permanecem organizadas de forma independente.
- O sistema não presume curso único nem restringe a disciplinas de Sistemas de Informação.

Critérios de permissão, validação e fluxo: **Pendente de definição.**

## 16. Dependências

- funcionalidade de cursos ([../cursos/spec.md](../cursos/spec.md));
- autenticação e perfis/permissões;
- definição de conteúdos/recursos de estudo, se houver vínculo;
- indefinições de [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).

## 17. Pendências de definição

- Atributos e regras de unicidade da disciplina.
- Operações permitidas.
- Possibilidade de compartilhamento entre cursos.
- Regras de integridade com curso e conteúdos.
- Perfis autorizados e permissões.
