# StudySpace — Visão Geral

## 1. Identificação

- **Nome:** StudySpace
- **Tipo:** Plataforma educacional web
- **Público-alvo:** estudantes universitários
- **Idioma:** português brasileiro (`pt_BR`)
- **Fuso horário:** America/Sao_Paulo
- **Repositório:** aplicação Laravel (Git)

## 2. Objetivo

Centralizar recursos e funcionalidades que auxiliem estudantes universitários na organização da vida acadêmica, no acompanhamento de disciplinas e na utilização de ferramentas relacionadas aos estudos.

## 3. Contexto atual

O StudySpace encontra-se em **estágio inicial**. O repositório contém apenas o esqueleto padrão do Laravel 13, com:

- rota pública `/` que exibe a página inicial padrão do Laravel (`resources/views/welcome.blade.php`);
- endpoint de verificação de integridade `/up`;
- modelo `User` padrão e migrations padrão (`users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`);
- testes de exemplo padrão do Laravel;
- configuração de ambiente local apontando para MariaDB/MySQL em banco denominado `studyspace`.

**Não há funcionalidades de negócio implementadas** (cursos, disciplinas, conteúdos, recursos de estudo, autenticação, perfis, permissões ou administração). Os detalhes técnicos do estado atual estão em [04-arquitetura.md](04-arquitetura.md).

## 4. Problema que a plataforma propõe resolver

Estudantes universitários lidam com informações acadêmicas dispersas (cursos, disciplinas, conteúdos e materiais de estudo). O StudySpace pretende centralizar esses recursos em uma única plataforma, conforme o propósito declarado no documento de instruções do projeto.

As regras específicas de cada problema de negócio ainda não foram definidas. Ver [02-regras-de-negocio.md](02-regras-de-negocio.md).

## 5. Escopo previsto

As áreas abaixo são declaradas como escopo a investigar e desenvolver. **Nenhuma delas está implementada ou especificada em detalhe neste momento.**

| Área | Situação | Fonte |
|---|---|---|
| Organização acadêmica | Escopo declarado; regras pendentes | Instruções do projeto |
| Cursos | Escopo declarado; regras pendentes | Instruções do projeto |
| Disciplinas | Escopo declarado; regras pendentes | Instruções do projeto |
| Usuários | Escopo declarado; apenas modelo `User` padrão existe | Instruções do projeto / código |
| Organização dos conteúdos | Escopo declarado; regras pendentes | Instruções do projeto |
| Recursos de estudo | Escopo declarado; regras pendentes | Instruções do projeto |
| Administração da plataforma | Escopo declarado; regras pendentes | Instruções do projeto |
| Permissões e níveis de acesso | Escopo declarado; regras pendentes | Instruções do projeto |
| Relacionamentos entre os dados | Escopo declarado; apenas relações padrão do Laravel | Instruções do projeto / código |

### 5.1 Regra importante sobre cursos

Os registros iniciais da plataforma estavam concentrados no curso de **Sistemas de Informação**. O projeto deve permitir **organização independente por curso**, com cadastro de diferentes cursos e suas respectivas disciplinas. Não se deve presumir que todos os estudantes pertençam ao mesmo curso.

O detalhamento dessa regra (atributos de curso, vínculo de usuários, vínculo de disciplinas etc.) está pendente de definição. Ver [02-regras-de-negocio.md](02-regras-de-negocio.md) e [05-banco-de-dados.md](05-banco-de-dados.md).

## 6. Fora de escopo

Pendente de definição. Não há documento que liste explicitamente itens fora de escopo.

## 7. Metodologia de desenvolvimento

O projeto segue **Spec-Driven Development (SDD)**, com o ciclo oficial:

1. **SPEC** — definir o que deve ser desenvolvido.
2. **PLAN** — planejar como será desenvolvido.
3. **IMPLEMENT** — implementar após aprovação.
4. **TEST** — executar os testes.
5. **REVIEW** — revisar a implementação.
6. **DOCUMENT** — atualizar a documentação.

Nenhuma implementação deve começar sem especificação adequada e plano aprovado. A organização das funcionalidades está registrada em [decisions/004-organizacao-das-funcionalidades.md](decisions/004-organizacao-das-funcionalidades.md).

## 8. Documentos relacionados

- [01-requisitos.md](01-requisitos.md) — requisitos funcionais e não funcionais.
- [02-regras-de-negocio.md](02-regras-de-negocio.md) — regras de negócio.
- [03-perfis-e-permissoes.md](03-perfis-e-permissoes.md) — perfis e permissões.
- [04-arquitetura.md](04-arquitetura.md) — arquitetura técnica.
- [05-banco-de-dados.md](05-banco-de-dados.md) — estrutura de dados.
- [06-interface-e-identidade-visual.md](06-interface-e-identidade-visual.md) — interface e identidade visual.
- [features/README.md](features/README.md) — especificações de funcionalidades.
- [decisions/](decisions/) — decisões técnicas e de produto.
