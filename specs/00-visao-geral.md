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

A primeira versão está implementada, com seis funcionalidades: autenticação, conta, usuários, cursos, disciplinas e progresso do estudante. O estudante cria a conta, escolhe o curso, consulta as disciplinas e marca as que está cursando e as que já concluiu. O administrador gerencia os cadastros.

O administrador também publica materiais padrão em cada disciplina, e os estudantes do curso consultam. Cada estudante guarda os próprios documentos, notas e pastas, só para si ou para quem aceitar um convite. Os detalhes técnicos estão em [04-arquitetura.md](04-arquitetura.md).

## 4. Problema que a plataforma propõe resolver

Estudantes universitários lidam com informações acadêmicas dispersas (cursos, disciplinas, conteúdos e materiais de estudo). O StudySpace pretende centralizar esses recursos em uma única plataforma, conforme o propósito declarado no documento de instruções do projeto.

As regras definidas até agora estão em [02-regras-de-negocio.md](02-regras-de-negocio.md).

## 5. Escopo previsto

| Área | Situação |
|---|---|
| Cursos | Implementada. Ver [features/cursos](features/cursos/spec.md) |
| Disciplinas | Implementada. Ver [features/disciplinas](features/disciplinas/spec.md) |
| Progresso do estudante | Implementada. Ver [features/progresso](features/progresso/spec.md) |
| Conta | Implementada. Ver [features/conta](features/conta/spec.md) |
| Usuários | Implementada. Ver [features/usuarios](features/usuarios/spec.md) |
| Permissões e níveis de acesso | Implementada. Ver [03-perfis-e-permissoes.md](03-perfis-e-permissoes.md) |
| Administração da plataforma | Implementada para cursos, disciplinas e usuários |
| Organização dos conteúdos | Implementada para materiais padrão e pessoais, por disciplina. Ver [features/materiais](features/materiais/spec.md) e [features/materiais-pessoais](features/materiais-pessoais/spec.md) |
| Recursos de estudo | Implementada para links, arquivos e textos do administrador. Demais recursos pendentes |

### 5.1 Regra importante sobre cursos

Os registros iniciais da plataforma estavam concentrados no curso de **Sistemas de Informação**. O projeto deve permitir **organização independente por curso**, com cadastro de diferentes cursos e suas respectivas disciplinas. Não se deve presumir que todos os estudantes pertençam ao mesmo curso.

O detalhamento está nas regras RN-01 a RN-03, RN-11 e RN-12 de [02-regras-de-negocio.md](02-regras-de-negocio.md).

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
