# Plano de Implementação — Usuários

> **Status:** Não iniciado. A especificação ([spec.md](spec.md)) está preliminar e depende da definição de autenticação, perfis/permissões e vínculo com cursos. Nenhuma implementação deve começar antes da aprovação da especificação e do plano.

## 1. Objetivo do plano

Descrever as etapas de alto nível para implementar o gerenciamento de usuários da plataforma.

## 2. Pré-requisitos

- Aprovação de [spec.md](spec.md) com definição de atributos, operações, perfis e vínculo com cursos.
- Aprovação do padrão de autenticação ([../../decisions/003-padrao-de-autenticacao.md](../../decisions/003-padrao-de-autenticacao.md)).
- Definição de perfis e permissões ([../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md)).
- Definição de cursos ([../cursos/spec.md](../cursos/spec.md)).
- Resolução das divergências de frontend/ambiente aplicáveis ([../../04-arquitetura.md](../../04-arquitetura.md)).

## 3. Decisões técnicas pendentes

- Necessidade de novos campos em `users` e/ou tabelas de vínculo com curso e de perfis/permissões.
- Relacionamento com cursos (um ou vários cursos).
- Rotas, controladores, Form Requests e Policies.
- Telas e componentes Blade.
- Estratégia de testes de banco (DIV-05) e uso ou não do `UserFactory`/`DatabaseSeeder` atuais.

## 4. Etapas previstas

1. **Especificação:** detalhar requisitos, regras, fluxos, permissões, dados e critérios de aceitação em [spec.md](spec.md).
2. **Aprovação da spec:** validar pendências e registrar decisões.
3. **Plano técnico detalhado:** definir migrations, modelo Eloquent e relacionamentos, rotas, controller, validação, Policy, views e casos de teste.
4. **Aprovação do plano:** autorizar a implementação.
5. **Implementação:** executar somente o escopo aprovado, respeitando `CLAUDE.md` e as regras em `.claude/rules/`.
6. **Testes:** implementar e executar os casos de [test-cases.md](test-cases.md).
7. **Revisão:** validar permissões, proteção de dados, vínculo com cursos, integridade e idioma.
8. **Documentação:** atualizar [spec.md](spec.md), changelog e documentos afetados (banco, permissões, arquitetura).

## 5. Riscos e dependências

- Depende de autenticação, perfis/permissões e cursos; mudanças nesses itens afetam usuários.
- Exclusão de usuários com dados vinculados e tratamento de dados pessoais exigem regra explícita.
- Exclusão de dados exige autorização.

## 6. Pendências

Ver seção 17 de [spec.md](spec.md).
