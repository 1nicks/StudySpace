# StudySpace — Perfis e Permissões

## 1. Perfis de usuário

| Perfil | Valor em `users.role` | Descrição |
|---|---|---|
| Estudante | `student` | Consulta as disciplinas do próprio curso e marca o próprio progresso. É o perfil de quem se cadastra. |
| Administrador | `administrator` | Gerencia usuários, cursos e disciplinas. Não tem curso. |

Cada usuário tem um só perfil. O primeiro administrador é criado por `php artisan studyspace:criar-admin`, e os seguintes por outro administrador.

## 2. Matriz de permissões

| Operação | Visitante | Estudante | Administrador |
|---|---|---|---|
| Criar a própria conta e entrar | Sim | Não se aplica | Não se aplica |
| Ver o painel | Não | Sim, do próprio curso | Sim, com totais |
| Marcar disciplinas como cursando ou concluídas | Não | Sim, só para si e no próprio curso | Não |
| Alterar o próprio nome e a própria foto | Não | Sim | Sim |
| Ver e baixar materiais | Não | Sim, os ativos do próprio curso | Sim, pela gestão |
| Guardar itens pessoais nas disciplinas | Não | Sim, no próprio curso | Não |
| Ver itens pessoais de outra pessoa | Não | Só com convite aceito e e-mail confirmado | Só com convite aceito e e-mail confirmado |
| Gerenciar cursos | Não | Não | Sim |
| Gerenciar disciplinas | Não | Não | Sim |
| Gerenciar materiais das disciplinas | Não | Não | Sim |
| Gerenciar usuários | Não | Não | Sim |
| Alterar o próprio perfil ou inativar a própria conta | Não | Não | Não |
| Excluir registros | Não | Não | Não |

As permissões são globais. O escopo por curso vale para a consulta e a marcação do estudante.

## 3. Aplicação no código

- Policies: `CoursePolicy`, `SubjectPolicy`, `MaterialPolicy`, `StudyItemPolicy`, `StudyItemSharePolicy` e `UserPolicy`.
- A página da conta não usa Policy: a rota não recebe outro usuário e sempre trabalha com quem está conectado.
- Sem conta, a pessoa vai para a tela de entrada. Sem permissão, recebe a página "Acesso negado" (HTTP 403).
- Item pessoal sem acesso responde "Página não encontrada" (HTTP 404), igual a um item que não existe.
- Conta inativa perde o acesso na requisição seguinte (`EnsureUserIsActive`).

## 4. Pendências

| Código | Pendência | Situação |
|---|---|---|
| P-01 | Perfis e níveis de acesso | Resolvida em [DEC-005](decisions/005-regras-iniciais-do-dominio.md) |
| P-02 | Padrão de autenticação | Resolvida em [DEC-003](decisions/003-padrao-de-autenticacao.md) |
| P-03 | Permissões globais ou por curso | Resolvida: globais |
| P-04 | Auditoria de ações administrativas | Pendente de definição |
