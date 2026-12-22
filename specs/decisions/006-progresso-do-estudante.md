# DEC-006 — Progresso do estudante nas disciplinas

## 1. Identificador

DEC-006

## 2. Título

Marcação de disciplinas cursando e concluídas

## 3. Contexto

O estudante só consultava a grade do curso. Faltava registrar o que ele já concluiu e o que está cursando, inclusive quando não segue a ordem dos períodos.

## 4. Decisão tomada

Pedido pelo responsável pelo projeto em 22/12/2026:

1. O estudante marca a disciplina como concluída.
2. O estudante pode pegar disciplinas de períodos mais à frente ou mais atrás, sem depender do período em que está.

Detalhes definidos durante a implementação, que podem ser revistos:

- são três situações: não cursada, cursando e concluída, e qualquer uma pode virar qualquer outra;
- não há limite de disciplinas em andamento nem checagem de pré-requisito;
- a plataforma não registra nota, data de conclusão nem tentativas;
- só o próprio estudante marca, e o administrador não vê nem altera a marcação;
- as marcações são guardadas quando a disciplina é inativada ou o estudante troca de curso.

**Status:** aprovada.

## 5. Justificativa

O período é a posição sugerida pelo curso, e o percurso de cada estudante é próprio. Três situações cobrem o pedido sem criar regras de matrícula, nota ou aprovação que ninguém definiu.

## 6. Consequências

- Pré-requisitos, se forem definidos, exigirão nova decisão.
- Uma disciplina equivalente em outro curso precisa ser marcada de novo, porque cada curso tem as próprias disciplinas (RN-12).

## 7. Referências

- [../02-regras-de-negocio.md](../02-regras-de-negocio.md)
- [../features/progresso/spec.md](../features/progresso/spec.md)
