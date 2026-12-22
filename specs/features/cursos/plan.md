# Plano de Implementação — Cursos

> **Status:** Implementado em 22/12/2026, conforme [spec.md](spec.md).

## 1. Componentes

- Migration `create_courses_table`, modelo `Course` e `CourseFactory`.
- `CourseController`, `CourseRequest`, `StatusRequest` e `CoursePolicy`.
- Views em `resources/views/admin/courses`.
- Comando `RegisterCurriculum`, `CurriculumService` e grades em `database/grades`.

## 2. Decisões técnicas

- Sem rota de exclusão, para que a regra de não apagar valha em qualquer tela.
- A situação tem rota própria (`PATCH admin/cursos/{course}/situacao`), separada da edição.
- O cadastro por grade é um comando, e não um seeder, para não criar dados em toda instalação. Ele reaproveita as regras de `CourseRequest` e `SubjectRequest` e grava tudo em uma transação.

## 3. Testes

Casos em [test-cases.md](test-cases.md). A suíte roda em SQLite na máquina local e em MariaDB 11.4.12 e SQLite no GitHub Actions.

## 4. Pendências

Ver seção 17 de [spec.md](spec.md).
