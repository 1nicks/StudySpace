# Casos de Teste — Usuários

> **Status:** Pendente de definição. A funcionalidade não está implementada e suas regras ainda não foram definidas, portanto não há casos executáveis.

## 1. Casos de teste previstos

Os cenários abaixo deverão ser detalhados após aprovação da [spec.md](spec.md).

| Código | Cenário | Status |
|---|---|---|
| TC-USR-01 | Cadastro de usuário conforme fluxo definido | Pendente de definição |
| TC-USR-02 | Validação de dados obrigatórios | Pendente de definição |
| TC-USR-03 | Tentativa de cadastro com e-mail já existente | Pendente de definição |
| TC-USR-04 | Consulta/listagem de usuários conforme permissão | Pendente de definição |
| TC-USR-05 | Edição de usuário por perfil autorizado | Pendente de definição |
| TC-USR-06 | Atribuição de perfil/permissões | Pendente de definição |
| TC-USR-07 | Vínculo do usuário com um ou mais cursos (conforme regra definida) | Pendente de definição |
| TC-USR-08 | Garantia de que o sistema não presume curso único para os usuários | Pendente de definição |
| TC-USR-09 | Tentativa de operação por usuário sem permissão | Pendente de definição |
| TC-USR-10 | Inativação/exclusão de usuário conforme regra definida | Pendente de definição |
| TC-USR-11 | Senha e `remember_token` não expostos em respostas | Pendente de definição |
| TC-USR-12 | Interface e mensagens em português brasileiro | Pendente de definição |

## 2. Requisitos de teste aplicáveis

- Testar permissões e autorizações.
- Testar proteção de dados sensíveis.
- Cobrir cenários alternativos e situações de erro.
- Seguir [.claude/rules/tests.md](../../../.claude/rules/tests.md).

## 3. Pendências

- Definir fluxos, dados de entrada e resultados esperados após aprovação da [spec.md](spec.md).
- Definir a estratégia de testes de banco (DIV-05 em [../../04-arquitetura.md](../../04-arquitetura.md)).
