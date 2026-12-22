# Especificação — Progresso do estudante

## 1. Identificação da funcionalidade

- **Nome:** Progresso do estudante
- **Módulo:** Organização acadêmica
- **Status da especificação:** Aprovada em 22/12/2026 ([DEC-006](../../decisions/006-progresso-do-estudante.md))
- **Status de implementação:** Implementada

## 2. Objetivo

Permitir que o estudante registre, na própria grade, as disciplinas que está cursando e as que já concluiu.

## 3. Contexto

A grade mostra a ordem sugerida pelo curso. Na prática, o estudante adianta ou deixa para depois algumas disciplinas.

## 4. Problema que resolve

Saber o que já foi feito, o que está em andamento e quanto falta para terminar o curso.

## 5. Atores envolvidos

Estudante.

## 6. Pré-condições

Ter um curso com ao menos uma disciplina ativa.

## 7. Requisitos funcionais

- Marcar e desmarcar uma disciplina como cursando ou concluída, direto no bloco da grade.
- Reunir as disciplinas em andamento em uma lista acima da grade, mesmo que sejam de períodos diferentes.
- Mostrar quantas disciplinas e quantas horas foram concluídas, em relação ao total do curso.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro.
- Entradas validadas no servidor, proteção CSRF ativa e autorização por Policies.
- Funciona sem JavaScript. Com ele, a página não recarrega a cada marcação.
- Persistência conforme [../../05-banco-de-dados.md](../../05-banco-de-dados.md).
- Identidade visual conforme [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).

## 9. Regras de negócio

- Cada disciplina tem uma situação por estudante: não cursada (inicial), cursando ou concluída (RN-14).
- Qualquer situação pode virar qualquer outra. Marcar de novo a situação atual a desfaz, e a disciplina volta a não cursada.
- O período não limita a escolha. Não há ordem obrigatória, pré-requisito nem número máximo de disciplinas em andamento (RN-15).
- O estudante marca somente disciplinas ativas do próprio curso, e somente para si.
- Disciplina inativada some do painel e deixa de contar no progresso. A marcação fica guardada e volta se a disciplina for reativada.
- Ao trocar de curso, o progresso passa a ser o do novo curso. As marcações do curso anterior ficam guardadas e voltam se o estudante retornar.
- Em curso inativo, quem já é estudante dele continua marcando.
- O total de horas soma as disciplinas que têm carga horária.

## 10. Fluxos principais

1. O estudante abre o **Painel**.
2. No bloco da disciplina, usa o botão **Cursando** ou **Concluída**.
3. O bloco muda de aparência, e a lista e os totais acima da grade são atualizados.

## 11. Fluxos alternativos

- Usar o botão que já está marcado desfaz a marcação.
- Uma disciplina em andamento passa a concluída com um só clique.
- Na lista **Cursando agora**, o nome da disciplina leva ao bloco dela na grade.

## 12. Exceções e situações de erro

- Situação inexistente é recusada, e nada é gravado.
- Disciplina de outro curso ou inativa e conta de administrador recebem "Acesso negado".
- Se a gravação falhar sem recarregar a página, a marcação anterior continua na tela e um aviso orienta a recarregar.

## 13. Permissões necessárias

Somente o próprio estudante (`SubjectPolicy::track`). O estudante marcado vem sempre da sessão, nunca da requisição.

## 14. Dados envolvidos

Tabela `enrollments`. Ver [../../05-banco-de-dados.md](../../05-banco-de-dados.md).

## 15. Critérios de aceitação

- O estudante marca disciplinas de qualquer período, em qualquer ordem.
- A marcação de um estudante não aparece para outro.
- A situação é reconhecida sem depender da cor, nos temas claro e escuro.
- A marcação funciona por teclado, com leitor de tela, no celular e sem JavaScript.
- Inativar uma disciplina ou trocar de curso não apaga marcações.

Os cenários e os testes que os cobrem estão em [test-cases.md](test-cases.md).

## 16. Dependências

[Disciplinas](../disciplinas/spec.md) e [Usuários](../usuarios/spec.md).

## 17. Pendências de definição

- Notas, datas de conclusão e reprovações.
- Consulta do progresso dos estudantes pelo administrador.
