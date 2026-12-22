# Plano de Implementação — Autenticação

> **Status:** Implementado em 22/12/2026, conforme [spec.md](spec.md).

## 1. Componentes

- Rotas `cadastro`, `entrar`, `sair`, `esqueci-a-senha` e `redefinir-senha`.
- Controladores em `app/Http/Controllers/Auth`.
- `LoginRequest` e `RegisterRequest` em `app/Http/Requests/Auth`.
- Middleware `EnsureUserIsActive`.
- Comando `CreateAdministrator`.
- Views em `resources/views/auth`.

## 2. Decisões técnicas

- Sem starter kit, porque os oficiais trazem Tailwind e outras dependências fora da stack definida.
- `AuthenticateSession` do Laravel encerra as outras sessões quando a senha muda.

## 3. Testes

Casos em [test-cases.md](test-cases.md). A suíte roda em SQLite na máquina local e em MariaDB 11.4.12 e SQLite no GitHub Actions.

## 4. Pendências

Ver seção 17 de [spec.md](spec.md).
