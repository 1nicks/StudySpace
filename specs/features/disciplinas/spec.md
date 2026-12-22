# Especificação — Disciplinas

## 1. Identificação da funcionalidade

- **Nome:** Disciplinas
- **Módulo:** Organização acadêmica
- **Status da especificação:** Aprovada em 22/12/2026 ([DEC-005](../../decisions/005-regras-iniciais-do-dominio.md))
- **Status de implementação:** Implementada

## 2. Objetivo

Permitir o cadastro de disciplinas, cada uma vinculada a um curso, e a consulta pelo estudante.

## 3. Contexto

Cada curso tem as próprias disciplinas, sem compartilhamento entre cursos.

## 4. Problema que resolve

Organizar as disciplinas de acordo com o curso a que pertencem.

## 5. Atores envolvidos

Administrador, que mantém o cadastro, e estudante, que consulta.

## 6. Pré-condições

Existir ao menos um curso ativo.

## 7. Requisitos funcionais

- Cadastrar, listar, buscar, filtrar por curso, editar, inativar e reativar disciplinas.
- Mostrar ao estudante, no painel, as disciplinas ativas do curso dele, agrupadas por período.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro.
- Entradas validadas no servidor, proteção CSRF ativa e autorização por Policies.
- Persistência conforme [../../05-banco-de-dados.md](../../05-banco-de-dados.md).
- Identidade visual conforme [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).

## 9. Regras de negócio

- Toda disciplina pertence a um só curso.
- Nome e código são únicos dentro do curso. Cursos diferentes podem repetir os dois.
- Curso e nome são obrigatórios. Código, período (1 a 20) e carga horária em horas (1 a 2000) são opcionais.
- Disciplina não é excluída, apenas inativada (RN-13).
- Disciplina inativa some do painel do estudante. As marcações dos estudantes ficam guardadas (RN-15).

## 10. Fluxos principais

1. O administrador abre **Disciplinas** e escolhe **Cadastrar disciplina**.
2. Seleciona o curso, preenche os dados e salva.
3. Os estudantes do curso passam a ver a disciplina no painel.

## 11. Fluxos alternativos

- O administrador filtra a listagem por curso.
- As disciplinas de uma grade pronta são cadastradas de uma vez por comando. Ver [Cursos](../cursos/spec.md).
- Disciplina de curso inativo continua editável.
- Curso sem disciplina ativa mostra um aviso no painel do estudante.

## 12. Exceções e situações de erro

- Curso inexistente ou inativo, valor fora da faixa e duplicidade no mesmo curso voltam para o formulário com a mensagem no campo.

## 13. Permissões necessárias

Cadastro somente por administrador (`SubjectPolicy`). O estudante consulta apenas o próprio curso.

## 14. Dados envolvidos

Tabela `subjects`. Ver [../../05-banco-de-dados.md](../../05-banco-de-dados.md).

## 15. Critérios de aceitação

- A disciplina fica vinculada ao curso escolhido.
- O estudante não vê disciplinas de outro curso.
- Estudante não acessa a gestão de disciplinas.

Os cenários e os testes que os cobrem estão em [test-cases.md](test-cases.md).

## 16. Dependências

[Cursos](../cursos/spec.md).

## 17. Pendências de definição

- Pré-requisitos entre disciplinas.
- Vínculo com outros recursos de estudo. Os materiais padrão estão em [Materiais](../materiais/spec.md).
