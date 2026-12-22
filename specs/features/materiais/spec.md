# Especificação — Materiais

## 1. Identificação da funcionalidade

- **Nome:** Materiais padrão
- **Módulo:** Organização acadêmica
- **Status da especificação:** Aprovada em 22/12/2026 ([DEC-007](../../decisions/007-materiais-padrao.md))
- **Status de implementação:** Implementada

## 2. Objetivo

Permitir que o administrador deixe materiais de estudo em cada disciplina, para consulta dos estudantes do curso.

## 3. Contexto

A grade do painel lista as disciplinas do curso. Cada uma passa a ter uma página com os seus materiais.

## 4. Problema que resolve

Reunir no mesmo lugar os links, arquivos e textos de cada disciplina.

## 5. Atores envolvidos

Administrador, que publica, e estudante, que consulta.

## 6. Pré-condições

Existir uma disciplina cadastrada.

## 7. Requisitos funcionais

- Cadastrar, editar, ordenar, inativar e reativar materiais de uma disciplina.
- Mostrar ao estudante os materiais ativos, na ordem definida, em uma página da disciplina aberta pela grade.
- Baixar o arquivo de um material.
- Mostrar na grade quantos materiais ativos cada disciplina tem.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro.
- Entradas validadas no servidor, proteção CSRF ativa e autorização por Policies.
- Arquivos no disco privado, entregues só pela aplicação.
- Funcionar com a configuração padrão do PHP.
- Persistência conforme [../../05-banco-de-dados.md](../../05-banco-de-dados.md).
- Identidade visual conforme [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).

## 9. Regras de negócio

- RN-17 a RN-19 de [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).
- Título é obrigatório, com até 150 caracteres. Descrição é opcional, com até 500.
- **Link:** só `http` ou `https`.
- **Arquivo:** `pdf`, `doc`, `docx`, `odt`, `ppt`, `pptx`, `odp`, `xls`, `xlsx`, `ods`, `csv`, `txt`, `png`, `jpg`, `jpeg` ou `zip`. A extensão e o conteúdo são conferidos.
- **Tamanho:** até 20 MB, ou o limite do PHP quando ele for menor. O formulário mostra o valor em vigor.
- **Texto:** até 20.000 caracteres, sem formatação. Quebras de linha e recuos são mantidos.
- O tipo é escolhido no cadastro e não muda.
- Material novo entra no fim da lista e já aparece para os estudantes.
- Material de disciplina inativa não aparece para o estudante.

## 10. Fluxos principais

1. O administrador abre **Disciplinas** e escolhe **Materiais** na linha da disciplina.
2. Escolhe **Cadastrar material**, preenche os dados e salva.
3. O estudante abre a disciplina na grade do painel e usa o material.

## 11. Fluxos alternativos

- O administrador muda a ordem com os botões de subir e descer.
- Na edição de um arquivo, salvar sem escolher outro mantém o atual.
- Disciplina sem material ativo mostra um aviso ao estudante.
- Sem JavaScript, o formulário mostra os três campos, e só o do tipo escolhido é aproveitado.

## 12. Exceções e situações de erro

- Campo inválido, formato não aceito ou arquivo acima do limite voltam para o formulário com a mensagem no campo.
- Envio acima do `post_max_size` do PHP mostra a página "Arquivo grande demais".
- Arquivo que não está mais no armazenamento responde "Página não encontrada".

## 13. Permissões necessárias

Gestão somente por administrador (`MaterialPolicy`). Página da disciplina somente por estudante do curso (`SubjectPolicy::view`). O download segue a mesma regra, e o administrador também pode baixar.

## 14. Dados envolvidos

Tabela `materials` e os arquivos em `storage/app/private/materials`.

## 15. Critérios de aceitação

- O material aparece só na disciplina em que foi cadastrado.
- Estudante de outro curso não vê nem baixa.
- Estudante não acessa a gestão de materiais.
- Conteúdo digitado nunca é interpretado como HTML.

Os cenários e os testes que os cobrem estão em [test-cases.md](test-cases.md).

## 16. Dependências

[Disciplinas](../disciplinas/spec.md).

## 17. Pendências de definição

- Materiais do estudante têm especificação própria, em [Materiais pessoais](../materiais-pessoais/spec.md).
- Limpeza de arquivos substituídos.
- Aviso ao estudante quando um material novo é publicado.
