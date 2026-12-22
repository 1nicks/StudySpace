# DEC-004 — Organização das funcionalidades (Spec-Driven Development)

## 1. Identificador

DEC-004

## 2. Título

Organização das funcionalidades e metodologia Spec-Driven Development

## 3. Contexto

O StudySpace está em estágio inicial, com apenas o esqueleto Laravel. O projeto precisa de um processo que impeça implementações sem requisitos definidos e que mantenha documentação e código alinhados.

## 4. Decisão tomada

Adotar **Spec-Driven Development** com o ciclo oficial:

1. SPEC — definir o que deve ser desenvolvido.
2. PLAN — planejar como será desenvolvido.
3. IMPLEMENT — implementar após aprovação.
4. TEST — executar os testes.
5. REVIEW — revisar a implementação.
6. DOCUMENT — atualizar a documentação.

E a seguinte organização documental:

- `specs/` — fonte oficial de requisitos, regras de negócio, arquitetura, banco, interface, decisões e especificações;
- `specs/features/<funcionalidade>/` — criada apenas para funcionalidade identificada ou confirmada, contendo `spec.md`, `plan.md` e `test-cases.md`;
- `specs/decisions/` — decisões técnicas e de produto;
- `docs/` — documentação operacional (instalação, desenvolvimento, implantação, changelog);
- `.claude/rules/` — regras de desenvolvimento para agentes (`backend.md`, `frontend.md`, `database.md`, `tests.md`).

Regras associadas:

- nenhuma implementação deve começar sem especificação adequada e plano aprovado;
- não inventar regras de negócio, funcionalidades ou comportamentos;
- informações ausentes devem ser registradas como **Pendente de definição**;
- evitar documentação duplicada, mantendo fonte oficial única por assunto;
- não criar pastas de funcionalidades sem funcionalidade identificada/confirmada.

**Status:** confirmada (decisão já estabelecida nas instruções do projeto).

## 5. Justificativa

Metodologia definida nas instruções oficiais do projeto para garantir que requisitos, planos e testes precedam a implementação e que a documentação reflita o comportamento real.

## 6. Consequências

- Toda nova funcionalidade deve passar pelo ciclo antes de código ser escrito.
- As regras de negócio pendentes ([../02-regras-de-negocio.md](../02-regras-de-negocio.md)) precisam ser definidas antes de funcionalidades correspondentes.
- Atualmente não existe pasta de funcionalidade em `specs/features/`, pois nenhuma funcionalidade de negócio está confirmada ou implementada ([../features/README.md](../features/README.md)).
- Alterações de código devem atualizar a documentação correspondente.

## 7. Referências

- [../00-visao-geral.md](../00-visao-geral.md)
- [../features/README.md](../features/README.md)
- [../../docs/desenvolvimento.md](../../docs/desenvolvimento.md)
