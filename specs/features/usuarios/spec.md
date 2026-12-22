# Especificação — Usuários

## 1. Identificação da funcionalidade

- **Nome:** Usuários
- **Módulo:** Cadastro e gestão de usuários
- **Status da especificação:** Aprovada em 22/12/2026 ([DEC-005](../../decisions/005-regras-iniciais-do-dominio.md))
- **Status de implementação:** Implementada

## 2. Objetivo

Permitir que administradores gerenciem as contas, os perfis e o vínculo de cada estudante com o curso.

## 3. Contexto

O estudante pode criar a própria conta ([Autenticação](../autenticacao/spec.md)). A gestão das contas é do administrador.

## 4. Problema que resolve

Manter as contas corretas e controlar quem acessa e quem administra a plataforma.

## 5. Atores envolvidos

Administrador.

## 6. Pré-condições

Administrador com conta ativa.

## 7. Requisitos funcionais

- Cadastrar, listar, buscar, editar, inativar e reativar usuários.
- Definir o perfil: estudante ou administrador.
- Definir o curso do estudante.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro.
- Entradas validadas no servidor, proteção CSRF ativa e autorização por Policies.
- Persistência conforme [../../05-banco-de-dados.md](../../05-banco-de-dados.md).
- Identidade visual conforme [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).

## 9. Regras de negócio

- **RN-02 e RN-03** de [../../02-regras-de-negocio.md](../../02-regras-de-negocio.md).
- Cada estudante tem exatamente um curso. Administrador não tem curso.
- O administrador define a senha inicial no cadastro. A edição não altera a senha.
- Trocar o e-mail de uma conta desfaz a confirmação do e-mail (RN-24), e a pessoa confirma o novo.
- Ninguém altera o próprio perfil nem inativa a própria conta, para que a plataforma não fique sem administrador.
- Usuário não é excluído, apenas inativado (RN-13).

## 10. Fluxos principais

1. O administrador abre **Usuários** e escolhe **Cadastrar usuário**.
2. Informa os dados, o perfil e, para estudante, o curso.
3. A pessoa entra com o e-mail e a senha inicial.

## 11. Fluxos alternativos

- Ao virar administrador, o estudante perde o vínculo com o curso. As marcações de progresso ficam guardadas.
- Estudante de curso inativo pode ser editado sem trocar de curso.

## 12. Exceções e situações de erro

- E-mail repetido, perfil inexistente e estudante sem curso voltam para o formulário com a mensagem no campo.
- Quem não tem permissão recebe "Acesso negado".

## 13. Permissões necessárias

Somente administrador (`UserPolicy`).

## 14. Dados envolvidos

Tabela `users`, com `role`, `is_active` e `course_id`. Ver [../../05-banco-de-dados.md](../../05-banco-de-dados.md).

## 15. Critérios de aceitação

- Estudantes podem pertencer a cursos diferentes.
- Estudante não acessa a gestão de usuários.
- Senha e `remember_token` não são expostos.

Os cenários e os testes que os cobrem estão em [test-cases.md](test-cases.md).

## 16. Dependências

[Autenticação](../autenticacao/spec.md) e [Cursos](../cursos/spec.md).

## 17. Pendências de definição

- Tratamento de pedidos de exclusão de dados pessoais, já que contas são apenas inativadas.
- Auditoria de ações administrativas (P-04).
