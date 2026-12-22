# Casos de Teste — Cursos

> **Status:** Preliminar. A funcionalidade não está implementada; existem apenas cenários derivados das regras confirmadas (RN-01 a RN-03). Os demais dependem de definição.

## 1. Casos derivados de regras confirmadas

| Código | Cenário | Resultado esperado | Status |
|---|---|---|---|
| TC-CUR-01 | Cadastrar dois ou mais cursos distintos | Os cursos são registrados de forma independente | Pendente de detalhamento (dados e fluxo) |
| TC-CUR-02 | Organizar disciplinas em cursos diferentes | Cada curso mantém suas respectivas disciplinas sem mistura indevida | Pendente de detalhamento |
| TC-CUR-03 | Fluxo que não pressupõe curso único | O sistema não trata todos os estudantes como pertencentes ao mesmo curso | Pendente de detalhamento |
| TC-CUR-04 | Cadastrar curso diferente de Sistemas de Informação | O cadastro é aceito sem restrição ao curso histórico | Pendente de detalhamento |

## 2. Casos dependentes de definição

| Código | Cenário | Status |
|---|---|---|
| TC-CUR-05 | Validação de campos obrigatórios e formato dos dados do curso | Pendente de definição |
| TC-CUR-06 | Tentativa de cadastrar curso duplicado (regra de unicidade) | Pendente de definição |
| TC-CUR-07 | Edição de curso por usuário autorizado | Pendente de definição |
| TC-CUR-08 | Tentativa de cadastro/edição por usuário sem permissão | Pendente de definição |
| TC-CUR-09 | Consulta/listagem de cursos | Pendente de definição |
| TC-CUR-10 | Tentativa de exclusão de curso com registros vinculados | Pendente de definição |
| TC-CUR-11 | Exclusão de curso sem autorização | Pendente de definição |
| TC-CUR-12 | Preservação de integridade entre curso e disciplinas | Pendente de definição |
| TC-CUR-13 | Interface e mensagens em português brasileiro | Pendente de definição |

## 3. Requisitos de teste aplicáveis

- Testar as regras RN-01 a RN-03 explicitamente.
- Testar permissões e autorizações.
- Cobrir cenários alternativos e situações de erro.
- Seguir [.claude/rules/tests.md](../../../.claude/rules/tests.md).

## 4. Pendências

- Definir fluxos, dados de entrada e resultados esperados de cada caso após aprovação da [spec.md](spec.md).
- Definir a estratégia de testes de banco (DIV-05 em [../../04-arquitetura.md](../../04-arquitetura.md)).
