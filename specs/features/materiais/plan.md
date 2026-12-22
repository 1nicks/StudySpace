# Plano de Implementação — Materiais

> **Status:** Implementado em 22/12/2026, conforme [spec.md](spec.md).

## 1. Componentes

- Migration `create_materials_table`, que só cria uma tabela, modelo `Material`, enum `MaterialType` e `MaterialFactory`.
- `Admin\MaterialController`, `MaterialRequest`, `MaterialPolicy` e `MaterialService`.
- `SubjectController` e `MaterialDownloadController`, para o estudante.
- `MaterialFiles`, com formatos, limite e tamanho por extenso.
- Views em `resources/views/admin/materials` e `resources/views/subjects`, e script `resources/js/material-form.js`.

## 2. Decisões técnicas

- **Disco privado:** o arquivo recebe um nome sorteado e sai por uma rota com Policy, sempre como download e com `nosniff`. Não depende de `storage:link`.
- **Limite:** é o menor entre 20 MB e o que o PHP aceita. Assim a tela não promete um tamanho que o servidor recusa.
- **Tipos do Office:** o PHP às vezes reconhece esses arquivos pelo pacote em que são gravados. A lista inclui esses tipos genéricos, e a extensão é conferida em separado.
- **Ordem:** a troca regrava as posições da disciplina em uma transação, com bloqueio da linha da disciplina.
- As rotas de gestão ficam sob o nome `admin.subjects.*`, para o menu manter **Disciplinas** como a seção atual.

## 3. Testes

Casos em [test-cases.md](test-cases.md). A suíte roda em SQLite na máquina local e em MariaDB 11.4.12 e SQLite no GitHub Actions.

## 4. Pendências

Ver seção 17 de [spec.md](spec.md).
