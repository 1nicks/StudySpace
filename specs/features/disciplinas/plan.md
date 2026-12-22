# Plano de Implementação — Disciplinas

> **Status:** Implementado em 22/12/2026, conforme [spec.md](spec.md).

## 1. Componentes

- Migration `create_subjects_table`, modelo `Subject` e `SubjectFactory`.
- `SubjectController`, `SubjectRequest`, `StatusRequest` e `SubjectPolicy`.
- `DashboardController`, com a consulta do estudante.
- Views em `resources/views/admin/subjects` e `dashboard-student.blade.php`.

## 2. Decisões técnicas

- A unicidade por curso existe na validação e em índices compostos no banco.
- A chave estrangeira usa `RESTRICT`, para que um curso com disciplinas não possa ser apagado.

## 3. Testes

Casos em [test-cases.md](test-cases.md). A suíte roda em SQLite na máquina local e em MariaDB 11.4.12 e SQLite no GitHub Actions.

## 4. Pendências

Ver seção 17 de [spec.md](spec.md).
