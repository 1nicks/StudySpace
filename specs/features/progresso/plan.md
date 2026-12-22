# Plano de Implementação — Progresso do estudante

> **Status:** Implementado em 22/12/2026, conforme [spec.md](spec.md).

## 1. Componentes

- Migration `create_enrollments_table`, modelo `Enrollment`, enum `EnrollmentStatus` e `EnrollmentFactory`.
- `EnrollmentController`, `EnrollmentRequest` e `SubjectPolicy::track`.
- `DashboardController`, que envia as situações do estudante para a grade.
- Componentes `grade`, `enrollment-form` e `current-subjects`, e `resources/js/progress.js`.

## 2. Decisões técnicas

- A migration só cria uma tabela. Nenhuma tabela existente muda.
- Sem registro, a disciplina está como não cursada. Desmarcar grava `not_taken` em vez de apagar a linha, conforme a RN-13.
- Há uma linha por estudante e disciplina, garantida por índice único no banco.
- Cada bloco tem um formulário comum, e cada botão envia a situação de destino. Repetir o mesmo envio não muda o resultado.
- Com JavaScript, o envio usa `fetch` na mesma rota e troca só o bloco e o resumo pelo HTML que o servidor devolve. Assim, os textos e os cálculos existem apenas no Blade.
- Os envios seguem uma fila, para que uma resposta antiga não substitua uma mais nova.

## 3. Testes

Casos em [test-cases.md](test-cases.md). A suíte roda em SQLite na máquina local e em MariaDB 11.4.12 e SQLite no GitHub Actions.

## 4. Pendências

Ver seção 17 de [spec.md](spec.md).
