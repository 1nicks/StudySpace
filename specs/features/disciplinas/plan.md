# Plano de Implementação — Disciplinas

> **Status:** Não iniciado. A especificação ([spec.md](spec.md)) está preliminar e depende da definição de regras de cursos, permissões e autenticação. Nenhuma implementação deve começar antes da aprovação da especificação e do plano.

## 1. Objetivo do plano

Descrever as etapas de alto nível para implementar o cadastro e a organização de disciplinas vinculadas aos cursos.

## 2. Pré-requisitos

- Aprovação de [spec.md](spec.md) com definição de atributos, operações, unicidade e vínculo com cursos.
- Definição da funcionalidade de cursos ([../cursos/spec.md](../cursos/spec.md)) e do significado de "organização independente por curso" (AMB-01).
- Definição de perfis e permissões ([../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md)).
- Definição do padrão de autenticação ([../../decisions/003-padrao-de-autenticacao.md](../../decisions/003-padrao-de-autenticacao.md)).
- Resolução das divergências de frontend/ambiente aplicáveis ([../../04-arquitetura.md](../../04-arquitetura.md)).

## 3. Decisões técnicas pendentes

- Modelo de dados da disciplina e chave estrangeira para curso.
- Regras de unicidade e de exclusão.
- Rotas, controladores, Form Requests e Policies.
- Telas e componentes Blade.
- Estratégia de testes de banco (DIV-05).

## 4. Etapas previstas

1. **Especificação:** detalhar requisitos, regras, fluxos, permissões, dados e critérios de aceitação em [spec.md](spec.md).
2. **Aprovação da spec:** validar pendências e registrar decisões.
3. **Plano técnico detalhado:** definir migration, modelo Eloquent e relacionamento com curso, rotas, controller, validação, Policy, views e casos de teste.
4. **Aprovação do plano:** autorizar a implementação.
5. **Implementação:** executar somente o escopo aprovado, respeitando `CLAUDE.md` e as regras em `.claude/rules/`.
6. **Testes:** implementar e executar os casos de [test-cases.md](test-cases.md).
7. **Revisão:** validar vínculo com curso, independência por curso, permissões, integridade e idioma.
8. **Documentação:** atualizar [spec.md](spec.md), changelog e documentos afetados.

## 5. Riscos e dependências

- Depende diretamente da definição de cursos; alterações no modelo de curso podem afetar disciplinas.
- Regras de exclusão e integridade precisam ser explicitadas antes da implementação.
- Exclusão de dados exige autorização.

## 6. Pendências

Ver seção 17 de [spec.md](spec.md).
