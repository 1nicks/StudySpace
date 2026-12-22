# Casos de Teste — Disciplinas

> **Status:** Preliminar. A funcionalidade não está implementada; existem apenas cenários derivados das regras confirmadas. Os demais dependem de definição.

## 1. Casos derivados de regras confirmadas

| Código | Cenário | Resultado esperado | Status |
|---|---|---|---|
| TC-DIS-01 | Cadastrar disciplina vinculada a um curso existente | Disciplina registrada com vínculo ao curso | Pendente de detalhamento (dados e fluxo) |
| TC-DIS-02 | Cadastrar disciplinas em cursos diferentes | Cada disciplina permanece vinculada ao seu respectivo curso | Pendente de detalhamento |
| TC-DIS-03 | Consultar disciplinas de um curso | São exibidas apenas as disciplinas daquele curso | Pendente de detalhamento |
| TC-DIS-04 | Cadastrar disciplinas sem restrição ao curso de Sistemas de Informação | Disciplinas de outros cursos são aceitas | Pendente de detalhamento |

## 2. Casos dependentes de definição

| Código | Cenário | Status |
|---|---|---|
| TC-DIS-05 | Validação de campos obrigatórios da disciplina | Pendente de definição |
| TC-DIS-06 | Vinculação a curso inexistente | Pendente de definição |
| TC-DIS-07 | Duplicidade conforme regra de unicidade definida | Pendente de definição |
| TC-DIS-08 | Edição de disciplina por usuário autorizado | Pendente de definição |
| TC-DIS-09 | Tentativa de operação por usuário sem permissão | Pendente de definição |
| TC-DIS-10 | Exclusão de disciplina conforme regra definida | Pendente de definição |
| TC-DIS-11 | Comportamento de disciplina quando o curso é inativado/excluído | Pendente de definição |
| TC-DIS-12 | Integridade referencial entre disciplina e curso | Pendente de definição |
| TC-DIS-13 | Interface e mensagens em português brasileiro | Pendente de definição |

## 3. Requisitos de teste aplicáveis

- Testar o vínculo e a independência por curso (RN-01 a RN-03).
- Testar permissões e autorizações.
- Cobrir cenários alternativos e situações de erro.
- Seguir [.claude/rules/tests.md](../../../.claude/rules/tests.md).

## 4. Pendências

- Definir fluxos, dados de entrada e resultados esperados após aprovação da [spec.md](spec.md).
- Definir a estratégia de testes de banco (DIV-05 em [../../04-arquitetura.md](../../04-arquitetura.md)).
