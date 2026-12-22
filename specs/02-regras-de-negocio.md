# StudySpace — Regras de Negócio

## 1. Situação atual

As regras de contas, perfis, cursos, disciplinas, usuários, progresso do estudante e materiais padrão estão implementadas. O detalhe de cada uma está na especificação da funcionalidade, em [features/](features/README.md). O que não tiver fundamento em decisão do projeto ou em código existente fica marcado como **Pendente de definição**.

## 2. Regras estabelecidas

| Código | Regra | Status | Fonte |
|---|---|---|---|
| RN-01 | A plataforma deve permitir organização independente por curso, com cadastro de diferentes cursos e suas respectivas disciplinas. | Confirmado | Instruções do projeto |
| RN-02 | Não se deve presumir que todos os estudantes pertencem ao mesmo curso. | Confirmado | Instruções do projeto |
| RN-03 | O foco histórico inicial em Sistemas de Informação não limita a plataforma a um único curso. | Confirmado | Instruções do projeto |
| RN-04 | Toda interface e documentação devem usar português brasileiro; datas em DD/MM/AAAA, horários em 24 h, valores em R$ e fuso America/Sao_Paulo. | Confirmado | Instruções do projeto |
| RN-05 | O banco de dados deve usar MariaDB 11.4.12, InnoDB, `utf8mb4` e `utf8mb4_unicode_ci`, com integridade referencial, índices e chaves estrangeiras adequados e uso de transações quando necessário. | Confirmado | Instruções do projeto e `CLAUDE.md` |
| RN-06 | Dados existentes não podem ser excluídos sem autorização. | Confirmado | `CLAUDE.md` |
| RN-07 | Nenhuma implementação deve começar sem especificação adequada e plano aprovado. | Confirmado | Instruções do projeto |
| RN-08 | Funcionalidades só podem ser documentadas como existentes se identificadas no projeto ou confirmadas no escopo; não é permitido inventar regras ou comportamentos. | Confirmado | Instruções do projeto |
| RN-09 | Há dois perfis: estudante e administrador. Só o administrador gerencia usuários, cursos e disciplinas. | Confirmado | [DEC-005](decisions/005-regras-iniciais-do-dominio.md) |
| RN-10 | O próprio estudante cria a conta, com e-mail e senha. | Confirmado | [DEC-003](decisions/003-padrao-de-autenticacao.md) |
| RN-11 | Cada estudante pertence a um curso. Administrador não tem curso. | Confirmado | [DEC-005](decisions/005-regras-iniciais-do-dominio.md) |
| RN-12 | Cada disciplina pertence a um só curso, e o estudante vê apenas as disciplinas do próprio curso. | Confirmado | [DEC-005](decisions/005-regras-iniciais-do-dominio.md) |
| RN-13 | Usuários, cursos e disciplinas não são excluídos, apenas inativados. | Confirmado | [DEC-005](decisions/005-regras-iniciais-do-dominio.md) |
| RN-14 | Cada pessoa altera o nome e a foto da própria conta, e só da própria. A foto é opcional. | Confirmado | Pedido do responsável em 22/12/2026, em [conta](features/conta/spec.md) |
| RN-15 | Cada estudante marca, para si, as disciplinas do próprio curso como cursando ou concluída, e pode desfazer. As marcações não são apagadas quando a disciplina é inativada ou o estudante troca de curso. | Confirmado | [DEC-006](decisions/006-progresso-do-estudante.md) |
| RN-16 | O período é uma sugestão do curso. O estudante pode cursar e concluir disciplinas de qualquer período, em qualquer ordem. | Confirmado | [DEC-006](decisions/006-progresso-do-estudante.md) |
| RN-17 | O administrador publica materiais padrão nas disciplinas: links, arquivos e textos. O estudante consulta e não altera. | Confirmado | [DEC-007](decisions/007-materiais-padrao.md) |
| RN-18 | O estudante vê os materiais ativos das disciplinas ativas do próprio curso, de qualquer período. | Confirmado | [DEC-007](decisions/007-materiais-padrao.md) |
| RN-19 | Material não é excluído, apenas inativado. Trocar o arquivo de um material não apaga o anterior do armazenamento. | Confirmado | [DEC-007](decisions/007-materiais-padrao.md) |
| RN-20 | Cada estudante guarda pastas, documentos e notas nas disciplinas ativas do próprio curso. Só o dono vê, e o administrador não tem acesso especial. | Confirmado | [DEC-008](decisions/008-materiais-pessoais.md) |
| RN-21 | O dono pode convidar outros usuários para um item. O convidado só vê depois de aceitar. | Confirmado | [DEC-008](decisions/008-materiais-pessoais.md) |
| RN-22 | Quem aceita um convite vê e baixa, mas não altera. O convite para uma pasta vale para tudo o que está nela, agora e depois. | Confirmado | [DEC-008](decisions/008-materiais-pessoais.md) |
| RN-23 | Item pessoal não é excluído. O dono remove e pode restaurar, e o acesso de outras pessoas fica suspenso enquanto isso. | Confirmado | [DEC-008](decisions/008-materiais-pessoais.md) |
| RN-24 | Só quem confirmou o e-mail da conta recebe convites e abre o que foi compartilhado. A confirmação não é exigida para entrar. | Confirmado | [DEC-009](decisions/009-confirmacao-de-email-e-limites.md) |
| RN-25 | Cada conta tem um limite de espaço para documentos pessoais, e os removidos contam. | Confirmado | [DEC-009](decisions/009-confirmacao-de-email-e-limites.md) |

## 3. Regras de domínio pendentes de definição

- **Materiais pessoais:** aviso de convite por e-mail e exclusão definitiva, sem a qual quem enche o espaço (RN-25) não consegue liberá-lo.
- **Disciplinas:** pré-requisitos. Hoje não existem na plataforma e não limitam a marcação (RN-16).
- **Progresso do estudante:** notas, datas de conclusão e reprovações.
- **Usuários:** tratamento de pedidos de exclusão de dados pessoais.
- **Administração:** auditoria de ações administrativas.

## 4. Ambiguidades registradas

| Código | Ambiguidade | Situação |
|---|---|---|
| AMB-01 | Significado de "organização independente por curso". | Resolvida: cada curso tem as próprias disciplinas e os próprios estudantes (RN-11 e RN-12) |
| AMB-02 | "Organização dos conteúdos" e "recursos de estudo" sem tipos, estrutura ou regras. | Resolvida para os materiais padrão (RN-17 a RN-19). E para os pessoais (RN-20 a RN-25) |
| AMB-03 | Perfis existentes e atribuição de permissões. | Resolvida: RN-09 e [03-perfis-e-permissoes.md](03-perfis-e-permissoes.md) |

## 5. Regras técnicas aplicáveis ao domínio

- [.claude/rules/database.md](../.claude/rules/database.md)
- [.claude/rules/backend.md](../.claude/rules/backend.md)
