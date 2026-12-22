# DEC-003 — Padrão de autenticação

## 1. Identificador

DEC-003

## 2. Título

Padrão de autenticação da plataforma

## 3. Contexto

O projeto tinha apenas a estrutura padrão do Laravel: modelo `User`, tabelas de apoio e o guard `web` com driver `session`. Os starter kits oficiais trazem Tailwind e outras dependências fora da stack definida.

## 4. Decisão tomada

- Implementação própria sobre os recursos do Laravel, sem starter kit nem pacote adicional.
- Cadastro feito pelo próprio estudante, com e-mail e senha.
- Redefinição de senha por link enviado ao e-mail.
- Verificação de e-mail não obrigatória para entrar. A [DEC-009](009-confirmacao-de-email-e-limites.md) passou a exigi-la para receber convites.
- Primeiro administrador criado por comando no terminal.

**Status:** aprovada em 22/12/2026.

## 5. Justificativa

Mantém a stack definida e aproveita os mecanismos de segurança do framework: hash de senha, CSRF, limite de tentativas e renovação de sessão.

## 6. Consequências

- As telas e os controladores de acesso são mantidos no projeto.
- A redefinição de senha depende de um serviço de e-mail configurado em produção (IMP-07 em [../../docs/implantacao.md](../../docs/implantacao.md)).
- Regras detalhadas em [../features/autenticacao/spec.md](../features/autenticacao/spec.md).

## 7. Referências

- [../03-perfis-e-permissoes.md](../03-perfis-e-permissoes.md)
- [005-regras-iniciais-do-dominio.md](005-regras-iniciais-do-dominio.md)
