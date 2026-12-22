# Especificações de Funcionalidades

## 1. Estrutura

Cada funcionalidade possui sua própria pasta em `specs/features/`, contendo:

- `spec.md` — especificação funcional;
- `plan.md` — plano técnico de implementação;
- `test-cases.md` — casos de teste.

A estrutura e o fluxo de trabalho são definidos em [decisions/004-organizacao-das-funcionalidades.md](../decisions/004-organizacao-das-funcionalidades.md).

## 2. Funcionalidades documentadas

| Funcionalidade | Pasta | Status da especificação | Implementação |
|---|---|---|---|
| Autenticação | [autenticacao/](autenticacao/spec.md) | Aprovada | Implementada |
| Cursos | [cursos/](cursos/spec.md) | Aprovada | Implementada |
| Disciplinas | [disciplinas/](disciplinas/spec.md) | Aprovada | Implementada |
| Progresso do estudante | [progresso/](progresso/spec.md) | Aprovada | Implementada |
| Conta | [conta/](conta/spec.md) | Aprovada | Implementada |
| Materiais | [materiais/](materiais/spec.md) | Aprovada | Implementada |
| Materiais pessoais | [materiais-pessoais/](materiais-pessoais/spec.md) | Aprovada | Implementada |
| Usuários | [usuarios/](usuarios/spec.md) | Aprovada | Implementada |

Outros recursos de estudo ainda não têm definição suficiente para uma pasta própria. Ver [02-regras-de-negocio.md](../02-regras-de-negocio.md).

## 3. Próximos passos

Antes de implementar uma nova funcionalidade:

1. Definir as regras e aprovar o `spec.md`.
2. Detalhar e aprovar o `plan.md`.
3. Implementar somente o escopo aprovado.
4. Atualizar `test-cases.md` e executar os testes.

## 4. Padrão de `spec.md`

Todo `spec.md` deve conter:

1. Identificação da funcionalidade.
2. Objetivo.
3. Contexto.
4. Problema que resolve.
5. Atores envolvidos.
6. Pré-condições.
7. Requisitos funcionais.
8. Requisitos não funcionais, quando aplicáveis.
9. Regras de negócio.
10. Fluxos principais.
11. Fluxos alternativos.
12. Exceções e situações de erro.
13. Permissões necessárias.
14. Dados envolvidos.
15. Critérios de aceitação.
16. Dependências.
17. Pendências de definição.

Seções sem informação devem usar **Pendente de definição**.
