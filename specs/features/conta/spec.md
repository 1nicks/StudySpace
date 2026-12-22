# Especificação — Conta

## 1. Identificação da funcionalidade

- **Nome:** Conta
- **Módulo:** Dados da própria pessoa
- **Status da especificação:** Aprovada em 22/12/2026, a pedido do responsável pelo projeto
- **Status de implementação:** Implementada

## 2. Objetivo

Permitir que cada pessoa altere o nome da própria conta e adicione uma foto.

## 3. Contexto

Antes, só o administrador alterava o nome, pela gestão de [Usuários](../usuarios/spec.md), e não havia foto.

## 4. Problema que resolve

Corrigir o próprio nome sem pedir a um administrador e reconhecer a conta em uso.

## 5. Atores envolvidos

Estudante e administrador.

## 6. Pré-condições

Conta ativa e sessão aberta.

## 7. Requisitos funcionais

- Abrir **Minha conta** pelo nome na sidebar.
- Alterar o próprio nome.
- Adicionar, trocar e remover a própria foto.
- Mostrar a foto na sidebar. Sem foto, mostrar as iniciais.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro.
- Entradas validadas no servidor e proteção CSRF ativa.
- Funcionar com a configuração padrão do PHP, sem `storage:link` e sem a extensão GD.
- Identidade visual conforme [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).

## 9. Regras de negócio

- **RN-14** de [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).
- O nome segue as regras do cadastro: obrigatório, com até 255 caracteres.
- A foto aceita JPG, PNG e WebP de até 2 MB. O tipo é lido do conteúdo do arquivo, e a imagem precisa ser legível. SVG não é aceito.
- O navegador recorta a foto no centro e a reduz para até 512 x 512 pixels antes do envio. Por isso, uma foto de celular com mais de 2 MB também serve.
- E-mail, senha, perfil, curso e situação não mudam nesta página.
- As iniciais são a primeira letra do primeiro e do último nome.
- Trocar ou remover a foto apaga o arquivo anterior. É a própria pessoa quem pede, então a RN-06 é respeitada. A RN-13 trata da conta, que continua sem exclusão.
- A foto só é entregue à própria pessoa.

## 10. Fluxos principais

1. A pessoa clica no próprio nome, na sidebar.
2. Altera o nome, escolhe uma foto e vê a prévia.
3. Salva, e a sidebar já mostra o nome e a foto.

## 11. Fluxos alternativos

- Salvar sem escolher arquivo mantém a foto atual.
- **Remover foto** pede confirmação e volta para as iniciais.
- Sem JavaScript, a foto vai como está, dentro do limite de 2 MB, e é recortada só na exibição.

## 12. Exceções e situações de erro

- Arquivo de outro tipo, ilegível ou acima do limite volta para o formulário com a mensagem no campo, e nada é alterado, nem o nome.
- Envio acima do limite total do servidor (`post_max_size`) mostra a página "Arquivo grande demais".

## 13. Permissões necessárias

Conta ativa. As rotas não recebem identificador de usuário e sempre usam quem está conectado.

## 14. Dados envolvidos

`users.name`, `users.photo_path` e os arquivos em `storage/app/private/account-photos`.

## 15. Critérios de aceitação

- Estudante e administrador alteram o próprio nome e a própria foto.
- Ninguém altera nem vê a foto de outra conta por essas rotas.
- A foto aparece na sidebar aberta, recolhida e no menu do celular.

Os cenários e os testes que os cobrem estão em [test-cases.md](test-cases.md).

## 16. Dependências

[Autenticação](../autenticacao/spec.md).

## 17. Pendências de definição

- Alteração de e-mail e senha pela própria pessoa.
- Exibição da foto em outras telas, como a lista de usuários.
