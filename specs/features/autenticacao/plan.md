# Plano de Implementação — Autenticação

> **Status:** Implementado em 22/12/2026, conforme [spec.md](spec.md).

## 1. Componentes

- Rotas `cadastro`, `entrar`, `sair`, `esqueci-a-senha`, `redefinir-senha` e `confirmar-email`.
- Controladores em `app/Http/Controllers/Auth`.
- `LoginRequest` e `RegisterRequest` em `app/Http/Requests/Auth`.
- Middleware `EnsureUserIsActive`.
- Comando `CreateAdministrator`.
- Views em `resources/views/auth`.

## 2. Decisões técnicas

- Sem starter kit, porque os oficiais trazem Tailwind e outras dependências fora da stack definida.
- `AuthenticateSession` do Laravel encerra as outras sessões quando a senha muda.
- A confirmação usa `MustVerifyEmail` e a notificação do Laravel, sem o middleware `verified`, porque só o compartilhamento depende dela. A assinatura do link é conferida no controlador, para o link vencido levar à tela em que se pede outro.
- O limite por IP usa um contador separado do limite por conta, e só conta os erros.

## 3. Testes

Casos em [test-cases.md](test-cases.md). A suíte roda em SQLite na máquina local e em MariaDB 11.4.12 e SQLite no GitHub Actions.

## 4. Pendências

Ver seção 17 de [spec.md](spec.md).
