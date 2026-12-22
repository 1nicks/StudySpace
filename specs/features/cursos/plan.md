# Plano de Implementação — Cursos

> **Status:** Não iniciado. A especificação ([spec.md](spec.md)) está preliminar e as regras de negócio dependem de definição. Nenhuma implementação deve começar antes da aprovação da especificação e do plano.

## 1. Objetivo do plano

Descrever as etapas de alto nível para implementar o cadastro e a organização de cursos, conforme as regras RN-01 a RN-03.

## 2. Pré-requisitos

- Aprovação de [spec.md](spec.md), com definição de atributos, operações e regras.
- Definição de perfis e permissões ([../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md)).
- Definição do padrão de autenticação ([../../decisions/003-padrao-de-autenticacao.md](../../decisions/003-padrao-de-autenticacao.md)).
- Definição do modelo de dados de cursos e da relação com disciplinas e usuários, além do significado de "organização independente por curso" (AMB-01).
- Resolução das divergências de frontend/ambiente aplicáveis ([../../04-arquitetura.md](../../04-arquitetura.md)).

## 3. Decisões técnicas pendentes

- Modelo de dados (tabela, campos, índices e restrições de unicidade).
- Relacionamento com disciplinas e com usuários, e como o isolamento por curso será aplicado.
- Rotas, controladores, Form Requests e Policies.
- Telas e componentes Blade.
- Estratégia de testes de banco (DIV-05).

## 4. Etapas previstas

1. **Especificação:** detalhar requisitos, regras, fluxos, permissões, dados e critérios de aceitação em [spec.md](spec.md).
2. **Aprovação da spec:** validar pendências e registrar decisões.
3. **Plano técnico detalhado:** definir migration, modelo Eloquent, rotas, controller, validação, Policy, views e casos de teste.
4. **Aprovação do plano:** autorizar a implementação.
5. **Implementação:** executar somente o escopo aprovado, respeitando `CLAUDE.md` e as regras em `.claude/rules/`.
6. **Testes:** implementar e executar os casos de [test-cases.md](test-cases.md).
7. **Revisão:** validar regras RN-01 a RN-03, permissões, integridade e idioma.
8. **Documentação:** atualizar [spec.md](spec.md), changelog e documentos afetados (arquitetura, banco, regras de negócio).

## 5. Riscos e dependências

- Interpretação incorreta de "organização independente por curso" pode comprometer o modelo de dados.
- Dependência das funcionalidades de disciplinas, usuários e permissões.
- Exclusão de cursos com registros vinculados exige regra explícita (proibição de exclusão sem autorização).

## 6. Pendências

Ver seção 17 de [spec.md](spec.md).
