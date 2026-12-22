# DEC-005 — Regras iniciais do domínio

## 1. Identificador

DEC-005

## 2. Título

Perfis, vínculos, exclusão, interface e ambiente da primeira versão

## 3. Contexto

As especificações de autenticação, usuários, cursos e disciplinas estavam pendentes de definição, e as divergências DIV-01 a DIV-06 aguardavam autorização.

## 4. Decisão tomada

Aprovado pelo responsável pelo projeto em 22/12/2026:

1. **Contas:** conforme [DEC-003](003-padrao-de-autenticacao.md).
2. **Perfis:** estudante e administrador. Só o administrador gerencia usuários, cursos e disciplinas.
3. **Vínculos:** cada estudante fica em um curso, e cada disciplina pertence a um só curso.
4. **Exclusão:** nada é apagado, só inativado.
5. **Interface:** Bootstrap 5 e jQuery 4 substituem o Tailwind. O tema segue o do sistema.
6. **Ambiente:** `pt_BR`, `America/Sao_Paulo` e MariaDB na configuração, com testes no GitHub Actions.

Detalhes definidos durante a implementação, que podem ser revistos:

- atributos de curso e disciplina, unicidade e faixas de valores;
- política de senha e limite de tentativas;
- efeito da inativação de um curso;
- proibição de alterar o próprio perfil ou a própria situação;
- fonte do sistema operacional, no lugar de `Instrument Sans`;
- testes em SQLite na máquina local e em MariaDB 11.4.12 no GitHub Actions.

**Status:** aprovada.

## 5. Justificativa

É o menor conjunto de regras que torna as quatro funcionalidades utilizáveis e respeita as decisões anteriores do projeto.

## 6. Consequências

- Um estudante em dois cursos exigirá uma tabela de vínculo e nova decisão.
- Disciplinas comuns a vários cursos são cadastradas em cada um deles.
- Pedidos de exclusão de dados pessoais ainda precisam de regra.

## 7. Referências

- [../02-regras-de-negocio.md](../02-regras-de-negocio.md)
- [../features/README.md](../features/README.md)
