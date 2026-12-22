# DEC-008 — Materiais pessoais e compartilhamento

## 1. Identificador

DEC-008

## 2. Título

Pastas, documentos e notas de cada usuário, com convite para outras pessoas

## 3. Contexto

Os materiais do próprio estudante estavam pendentes desde a [DEC-007](007-materiais-padrao.md). Em 22/12/2026, o responsável pelo projeto pediu que cada usuário possa guardar documentos, notas e pastas em cada matéria, vistos só por ele, e que possa ou não adicionar outros usuários, que precisam aceitar.

## 4. Decisão tomada

1. **Conteúdo:** pastas, documentos e notas, dentro de cada disciplina.
2. **Privacidade:** só o dono vê. Isso vale também em relação ao administrador.
3. **Compartilhamento:** opcional, por convite do dono, e só começa depois do aceite.

Detalhes definidos durante a implementação, que podem ser revistos:

- quem aceita vê e baixa, mas não edita nem convida outras pessoas;
- convidar para uma pasta vale para tudo o que está nela, agora e depois;
- a pessoa convidada pode ser de outro curso, e o dono pode convidar um administrador;
- o convite é feito pelo e-mail e aparece dentro do StudySpace, sem mensagem de e-mail;
- remover não apaga: o item vai para **Removidos** e pode ser restaurado;
- até 5 níveis de pastas;
- formatos e limite de arquivo iguais aos dos materiais padrão, e notas de até 20.000 caracteres, sem formatação.

**Status:** aprovada.

## 5. Justificativa

Os itens ficam em tabelas separadas da `materials`. Assim nenhuma consulta de materiais padrão, feita para o administrador e para o curso inteiro, alcança um item pessoal por engano.

## 6. Consequências

- A pasta `storage/app/private/study-items` passa a fazer parte do backup.
- Quem administra o servidor tem acesso aos arquivos e ao banco. A privacidade vale para a aplicação.
- Remover não libera espaço. Uma exclusão definitiva exige nova decisão, por causa da RN-06.

## 7. Referências

- [009-confirmacao-de-email-e-limites.md](009-confirmacao-de-email-e-limites.md): confirmação de e-mail e limite de espaço, definidos depois.
- [../02-regras-de-negocio.md](../02-regras-de-negocio.md)
- [../features/materiais-pessoais/spec.md](../features/materiais-pessoais/spec.md)
