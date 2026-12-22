# Especificação — Cursos

## 1. Identificação da funcionalidade

- **Nome:** Cursos
- **Módulo:** Organização acadêmica
- **Status da especificação:** Aprovada em 22/12/2026 ([DEC-005](../../decisions/005-regras-iniciais-do-dominio.md))
- **Status de implementação:** Implementada

## 2. Objetivo

Permitir o cadastro de diferentes cursos e a organização das disciplinas e dos estudantes por curso.

## 3. Contexto

Os registros iniciais da plataforma estavam concentrados em Sistemas de Informação. A plataforma atende qualquer curso, e nenhum curso vem cadastrado.

## 4. Problema que resolve

Evitar que a plataforma fique restrita a um único curso.

## 5. Atores envolvidos

Administrador. O estudante escolhe o curso no cadastro.

## 6. Pré-condições

Administrador com conta ativa.

## 7. Requisitos funcionais

- Cadastrar, listar, buscar, editar, inativar e reativar cursos.
- Mostrar quantas disciplinas e quantos usuários cada curso tem.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro.
- Entradas validadas no servidor, proteção CSRF ativa e autorização por Policies.
- Persistência conforme [../../05-banco-de-dados.md](../../05-banco-de-dados.md).
- Identidade visual conforme [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).

## 9. Regras de negócio

- **RN-01 a RN-03** de [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).
- O nome é obrigatório e único. A sigla é opcional, única e gravada em maiúsculas.
- Curso não é excluído, apenas inativado (RN-13).
- Curso inativo não recebe novos estudantes nem novas disciplinas. Os vínculos que já existem continuam.

## 10. Fluxos principais

1. O administrador abre **Cursos** e escolhe **Cadastrar curso**.
2. Informa nome e sigla e salva.
3. O curso passa a aparecer no cadastro de estudantes e disciplinas.

## 11. Fluxos alternativos

- Na listagem, o administrador busca por nome ou sigla.
- O administrador inativa ou reativa um curso.

## 12. Exceções e situações de erro

- Nome ou sigla repetidos e nome vazio voltam para o formulário com a mensagem no campo.
- O banco impede apagar curso que tenha disciplinas ou usuários.

## 13. Permissões necessárias

Somente administrador (`CoursePolicy`).

## 14. Dados envolvidos

Tabela `courses`. Ver [../../05-banco-de-dados.md](../../05-banco-de-dados.md).

## 15. Critérios de aceitação

- É possível cadastrar mais de um curso de forma independente.
- O cadastro não se limita a Sistemas de Informação.
- Estudante não acessa a gestão de cursos.

Os cenários e os testes que os cobrem estão em [test-cases.md](test-cases.md).

## 16. Dependências

[Disciplinas](../disciplinas/spec.md) e [Usuários](../usuarios/spec.md).

## 17. Pendências de definição

Nenhuma para o escopo atual.
