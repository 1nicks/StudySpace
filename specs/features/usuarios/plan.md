# Plano de Implementação — Usuários

> **Status:** Implementado em 22/12/2026, conforme [spec.md](spec.md).

## 1. Componentes

- Migration `add_academic_fields_to_users_table`.
- Enum `UserRole`, serviço `UserService` e `UserPolicy`.
- `UserController`, `UserRequest` e `StatusRequest`.
- Views em `resources/views/admin/users`.

## 2. Decisões técnicas

- `UserService` concentra a regra que liga perfil e curso, usada no cadastro público, na gestão e no comando.
- Perfil, situação e curso ficam fora da atribuição em massa do modelo.

## 3. Testes

Casos em [test-cases.md](test-cases.md). A suíte roda em SQLite na máquina local e em MariaDB 11.4.12 e SQLite no GitHub Actions.

## 4. Pendências

Ver seção 17 de [spec.md](spec.md).
