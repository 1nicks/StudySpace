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
| Autenticação | [autenticacao/](autenticacao/spec.md) | Preliminar — pendente de definição | Não implementada |
| Cursos | [cursos/](cursos/spec.md) | Preliminar — pendente de definição | Não implementada |
| Disciplinas | [disciplinas/](disciplinas/spec.md) | Preliminar — pendente de definição | Não implementada |
| Usuários | [usuarios/](usuarios/spec.md) | Preliminar — pendente de definição | Não implementada |

Nenhuma dessas funcionalidades está implementada no repositório (que contém apenas o esqueleto Laravel). As especificações registram apenas o escopo confirmado e as regras estabelecidas; o restante está marcado como **Pendente de definição**.

Demais áreas declaradas como escopo (organização dos conteúdos, recursos de estudo, administração da plataforma) ainda não possuem pasta de funcionalidade porque não há definição suficiente para individualizá-las — ver [00-visao-geral.md](../00-visao-geral.md) e [02-regras-de-negocio.md](../02-regras-de-negocio.md).

## 3. Próximos passos

Antes de implementar qualquer funcionalidade:

1. Resolver as pendências de definição registradas em cada `spec.md` e em [02-regras-de-negocio.md](../02-regras-de-negocio.md), [03-perfis-e-permissoes.md](../03-perfis-e-permissoes.md) e [decisions/003-padrao-de-autenticacao.md](../decisions/003-padrao-de-autenticacao.md).
2. Aprovar a especificação (`spec.md`).
3. Detalhar e aprovar o plano (`plan.md`).
4. Implementar somente o escopo aprovado.
5. Atualizar `test-cases.md` e executar os testes.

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
