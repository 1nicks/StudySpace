# StudySpace — Regras de Negócio

## 1. Situação atual

Nenhuma regra de negócio de domínio está implementada no código ou detalhada em especificação de funcionalidade. O repositório contém apenas o esqueleto do Laravel ([04-arquitetura.md](04-arquitetura.md)).

Este documento registra somente as regras efetivamente estabelecidas ou identificadas. Tudo que não estiver fundamentado em decisão do projeto ou em código existente fica marcado como **Pendente de definição**.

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

## 3. Regras de domínio pendentes de definição

As áreas abaixo foram declaradas como escopo, mas não possuem regras definidas. Cada item precisa ser especificado e aprovado antes de qualquer implementação.

### 3.1 Cursos e disciplinas

- Estrutura de um curso (atributos, identificação, situação ativa/inativa).
- Quais disciplinas pertencem a quais cursos e se existe compartilhamento de disciplinas entre cursos.
- Grau de independência dos dados por curso (como cursos diferentes são isolados).
- Existência de pré-requisitos, período/semestre, carga horária ou outros atributos de disciplina.

**Pendente de definição.**

### 3.2 Usuários e vínculos acadêmicos

- Como um usuário se vincula a um curso (um ou vários cursos).
- Quem cadastra usuários e cursos.
- Dados obrigatórios de usuário.
- Comportamento de contas inativas ou excluídas.

**Pendente de definição.**

### 3.3 Conteúdos e recursos de estudo

- Tipos de conteúdo organizados pela plataforma (o que é "conteúdo" e o que é "recurso de estudo").
- Estrutura de organização (por curso, disciplina, assunto etc.).
- Regras de autoria, visibilidade, compartilhamento e permissão de edição.

**Pendente de definição.**

### 3.4 Administração e permissões

- Perfis existentes e permissões de cada um.
- Escopo de atuação do administrador.
- Regras de acesso por curso ou por usuário.

**Pendente de definição.** Ver [03-perfis-e-permissoes.md](03-perfis-e-permissoes.md).

## 4. Ambiguidades registradas

| Código | Ambiguidade | Documentos afetados |
|---|---|---|
| AMB-01 | "Organização independente por curso" está declarada, mas não há definição de como o isolamento e o compartilhamento de dados entre cursos devem funcionar. | [05-banco-de-dados.md](05-banco-de-dados.md), [03-perfis-e-permissoes.md](03-perfis-e-permissoes.md) |
| AMB-02 | "Organização dos conteúdos" e "recursos de estudo" são declarados sem definição de tipos, estrutura ou regras. | [features/README.md](features/README.md), [05-banco-de-dados.md](05-banco-de-dados.md) |
| AMB-03 | Não há definição de quais perfis existem ou de como permissões são atribuídas. | [03-perfis-e-permissoes.md](03-perfis-e-permissoes.md) |

## 5. Regras técnicas aplicáveis ao domínio

Regras técnicas de persistência e desenvolvimento estão documentadas em:

- [.claude/rules/database.md](../.claude/rules/database.md)
- [.claude/rules/backend.md](../.claude/rules/backend.md)
- [02-regras-de-negocio.md](02-regras-de-negocio.md) (este documento, itens RN-05 e RN-06)
