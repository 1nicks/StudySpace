# DEC-007 — Materiais padrão das disciplinas

## 1. Identificador

DEC-007

## 2. Título

Materiais padrão publicados pelo administrador

## 3. Contexto

"Organização dos conteúdos" e "recursos de estudo" estavam no escopo sem tipos, autoria nem visibilidade (AMB-02). Em 22/12/2026, o responsável pelo projeto pediu que o administrador possa deixar materiais padrão para o estudante.

## 4. Decisão tomada

1. **Autoria:** só o administrador cadastra, edita, ordena e inativa materiais.
2. **Tipos:** link, arquivo ou texto, sempre dentro de uma disciplina.
3. **Visibilidade:** estudantes do curso da disciplina, em qualquer período.

Detalhes definidos durante a implementação, que podem ser revistos:

- o tipo não muda depois do cadastro;
- formatos aceitos: PDF, Word, PowerPoint, Excel, OpenDocument, CSV, TXT, PNG, JPG e ZIP;
- limite de 20 MB por arquivo, ou o limite do PHP quando ele for menor;
- texto simples de até 20.000 caracteres, sem formatação;
- o arquivo é sempre baixado, nunca aberto dentro do StudySpace;
- trocar o arquivo mantém o anterior no armazenamento, por causa da RN-06.

**Status:** aprovada.

## 5. Justificativa

Atende ao pedido com uma tabela só. O disco privado mantém a regra de acesso no download, e os textos sem HTML evitam XSS.

## 6. Consequências

- A pasta `storage/app/private/materials` passa a fazer parte do backup.
- Um material usado em duas disciplinas é cadastrado em cada uma.
- Materiais do próprio estudante exigem nova decisão. Ver a seção 7 de [../05-banco-de-dados.md](../05-banco-de-dados.md).

## 7. Referências

- [../02-regras-de-negocio.md](../02-regras-de-negocio.md)
- [../features/materiais/spec.md](../features/materiais/spec.md)
