# Especificação — Materiais pessoais

## 1. Identificação da funcionalidade

- **Nome:** Materiais pessoais
- **Módulo:** Organização acadêmica
- **Status da especificação:** Aprovada em 22/12/2026 ([DEC-008](../../decisions/008-materiais-pessoais.md))
- **Status de implementação:** Implementada

## 2. Objetivo

Permitir que cada estudante guarde documentos, notas e pastas em cada disciplina, só para si, e compartilhe um item com quem aceitar o convite.

## 3. Contexto

A página da disciplina já mostra os [materiais padrão](../materiais/spec.md), publicados pelo administrador. Os itens pessoais ficam na mesma página, em uma seção própria.

## 4. Problema que resolve

Reunir na disciplina o que é da própria pessoa, sem expor isso a mais ninguém.

## 5. Atores envolvidos

- **Dono:** o estudante que criou o item.
- **Pessoa convidada:** qualquer usuário, de qualquer curso ou perfil, convidado pelo dono.

## 6. Pré-condições

A disciplina estar ativa e ser do curso do estudante.

## 7. Requisitos funcionais

- Criar pastas, inclusive dentro de outras, enviar documentos e escrever notas.
- Renomear, mover, remover e restaurar os próprios itens, e editar as próprias notas.
- Convidar uma pessoa pelo e-mail, ver a situação de cada convite, cancelar o convite e retirar o acesso.
- Aceitar ou recusar um convite, ver em **Compartilhados comigo** o que foi aceito e sair de um item.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro.
- Entradas validadas no servidor, proteção CSRF ativa e autorização por Policies.
- Arquivos no disco privado, entregues só pela aplicação.
- Persistência conforme [../../05-banco-de-dados.md](../../05-banco-de-dados.md).
- Identidade visual conforme [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).

## 9. Regras de negócio

RN-20 a RN-25 de [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md), com estes detalhes:

### 9.1 Itens

- Nome obrigatório, com até 150 caracteres. No envio de documento, em branco, vale o nome do arquivo.
- Documentos seguem os formatos e o limite dos [materiais padrão](../materiais/spec.md). O arquivo é sempre baixado, com o nome atual do item.
- Cada conta tem 500 MB para documentos, somando todas as disciplinas. Os removidos contam, porque o arquivo continua guardado. O valor fica em `STUDY_STORAGE_QUOTA_MB`. Pastas e notas não contam.
- Notas têm até 20.000 caracteres, sem formatação. Quebras de linha e recuos são mantidos.
- Até 5 pastas, uma dentro da outra. Uma pasta não entra nela mesma nem em algo que está dentro dela.
- Um item só muda de lugar dentro da mesma disciplina. O tipo e o arquivo não mudam depois de criados.

### 9.2 Remoção

- Remover marca o item, sem apagar o registro nem o arquivo (RN-06). Ele sai das listas e dos endereços para todos, inclusive para quem tinha acesso.
- Remover uma pasta esconde o que está nela.
- Só o dono vê **Removidos**, por disciplina. Ao restaurar, o item volta para a mesma pasta e com os mesmos acessos. Se a pasta continua removida, ele volta para fora das pastas.

### 9.3 Acesso

- Sem convite aceito, qualquer endereço de um item responde "Página não encontrada", como se ele não existisse. Isso vale para o administrador e para o endereço de download.
- Quem não confirmou o e-mail da conta não vê convites nem o que já tinha aceitado. Ao confirmar, encontra tudo como estava.
- O convite para uma pasta cobre tudo o que está nela, inclusive o que entrar depois. O que sai da pasta deixa de ser visto.
- Quem foi convidado não vê o nome das pastas acima do item compartilhado.
- Quem aceitou vê e baixa. Não edita, não remove, não convida e não vê quem mais tem acesso.
- Com a conta do dono inativa, o compartilhamento fica suspenso.

### 9.4 Convites

- A resposta ao dono é a mesma com ou sem conta no e-mail informado. O nome da pessoa só aparece depois do aceite.
- O convite fica ligado à conta que existe naquele momento. Sem conta, ele não passa para quem se cadastrar depois com o mesmo e-mail. O dono convida de novo.
- O convite só aparece para quem confirmou o e-mail da conta (RN-24). Para o dono, ele continua como aguardando resposta, sem revelar que a conta existe.
- Antes de aceitar, a pessoa vê o nome e o tipo do item, a disciplina, e o nome e o e-mail de quem convidou. O conteúdo não.
- O menu mostra quantos convites esperam resposta.
- Quem recusou, saiu ou perdeu o acesso só volta com um novo convite. Um aceite feito ao mesmo tempo que a retirada não a desfaz.
- Limite de 30 convites por hora para cada pessoa.

## 10. Fluxos principais

1. O estudante abre a disciplina na grade e, em **Meus materiais**, envia um documento, escreve uma nota ou cria uma pasta.
2. Em **Compartilhar**, informa o e-mail de outra pessoa.
3. A pessoa vê o convite em **Compartilhados** e aceita.
4. O item passa a aparecer para ela, na mesma página.

## 11. Fluxos alternativos

- O dono cancela o convite ou retira o acesso.
- A pessoa recusa o convite, ou sai depois de aceitar.
- Quem muda de curso, ou tem a disciplina inativada, encontra no painel um link para o que guardou. Pode ver, editar, mover, baixar, compartilhar e remover, mas não adicionar itens.

## 12. Exceções e situações de erro

- Campo inválido, formato não aceito, arquivo acima do limite e pasta de destino que não é do dono voltam para o formulário com a mensagem no campo.
- Envio acima do limite do PHP mostra a página "Arquivo grande demais".
- O próprio e-mail não é aceito no convite.
- Documento que não cabe no espaço da conta volta para o formulário com o limite e o espaço usado, e nada é gravado.

## 13. Permissões necessárias

`StudyItemPolicy` e `StudyItemSharePolicy`. Ver [../../03-perfis-e-permissoes.md](../../03-perfis-e-permissoes.md).

## 14. Dados envolvidos

Tabelas `study_items` e `study_item_shares`. Ver [../../05-banco-de-dados.md](../../05-banco-de-dados.md).

## 15. Critérios de aceitação

- Só o dono e quem aceitou um convite chegam a um item, por qualquer endereço.
- Nenhuma tela do administrador mostra itens pessoais.
- Nada é apagado pela aplicação.

Os cenários e os testes que os cobrem estão em [test-cases.md](test-cases.md).

## 16. Dependências

[Disciplinas](../disciplinas/spec.md), [Materiais](../materiais/spec.md) e [Usuários](../usuarios/spec.md).

## 17. Pendências de definição

- Aviso de convite por e-mail, que depende da configuração de envio.
- Exclusão definitiva dos itens removidos. Sem ela, quem enche o espaço não consegue liberá-lo.
