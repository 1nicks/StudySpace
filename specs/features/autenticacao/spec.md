# Especificação — Autenticação

## 1. Identificação da funcionalidade

- **Nome:** Autenticação
- **Módulo:** Acesso à plataforma
- **Status da especificação:** Aprovada em 22/12/2026 ([DEC-005](../../decisions/005-regras-iniciais-do-dominio.md))
- **Status de implementação:** Implementada

## 2. Objetivo

Permitir que estudantes criem a própria conta e que todos os usuários entrem na plataforma com e-mail e senha.

## 3. Contexto

Implementação própria sobre o guard `web` do Laravel, sem starter kit. Ver [DEC-003](../../decisions/003-padrao-de-autenticacao.md).

## 4. Problema que resolve

Identificar o usuário e restringir o acesso às áreas protegidas.

## 5. Atores envolvidos

Visitante, estudante e administrador.

## 6. Pré-condições

- Para o cadastro, existir ao menos um curso ativo.
- Para a entrada, ter uma conta ativa.

## 7. Requisitos funcionais

- Cadastro do próprio estudante, com nome, e-mail, curso e senha.
- Entrada e saída.
- Opção "Continuar conectado".
- Redefinição de senha por link enviado ao e-mail.
- Confirmação do e-mail da conta por link.
- Criação do primeiro administrador por `php artisan studyspace:criar-admin`.

## 8. Requisitos não funcionais

- Interface e mensagens em português brasileiro.
- Entradas validadas no servidor, proteção CSRF ativa e autorização por Policies.
- Persistência conforme [../../05-banco-de-dados.md](../../05-banco-de-dados.md).
- Identidade visual conforme [../../06-interface-e-identidade-visual.md](../../06-interface-e-identidade-visual.md).

## 9. Regras de negócio

- O cadastro público sempre cria um estudante ativo. Perfil e situação enviados na requisição são ignorados.
- A senha tem no mínimo 8 caracteres, com letras e números.
- Depois de 5 tentativas erradas de entrada, o par e-mail e IP espera até 60 segundos.
- Depois de 50 tentativas erradas em 10 minutos, somando todas as contas, o IP espera até o fim do período. Entrar com sucesso não zera essa soma. Os valores ficam em `config/auth.php`, em `login_ip_limit`.
- O e-mail é gravado em minúsculas e é único.
- A confirmação do e-mail não é exigida para entrar, só para receber convites (RN-24). O link é enviado no cadastro e pode ser pedido de novo em **Compartilhados**, até 5 vezes por hora.
- O link de confirmação vale 60 minutos e só funciona para quem entrou na conta a que ele pertence.
- Se o envio falha no cadastro, a conta é criada, e o erro vai para o log.
- Conta criada pelo administrador ou pelo terminal também começa sem confirmação, e a pessoa pede o link.
- O link de redefinição vale 60 minutos.
- Trocar a senha encerra as outras sessões da conta.

## 10. Fluxos principais

1. **Cadastro:** o estudante preenche o formulário, a conta é criada e ele chega ao painel.
2. **Entrada:** o usuário informa e-mail e senha e chega ao painel ou à página que tentou abrir.
3. **Redefinição:** o usuário pede o link, cria a nova senha e volta para a entrada.
4. **Confirmação:** o usuário abre o link do e-mail, entra se for preciso e chega a **Compartilhados**.

## 11. Fluxos alternativos

- Sem curso ativo, a tela de cadastro avisa que o cadastro ainda não está aberto.
- Quem já entrou e abre a tela de entrada vai para o painel.

## 12. Exceções e situações de erro

- **Credenciais inválidas:** a mensagem é a mesma para e-mail desconhecido e senha errada.
- **Conta inativa:** o aviso só aparece quando a senha está certa.
- **Conta inativada com sessão aberta:** a sessão é encerrada na requisição seguinte.
- **Link de confirmação vencido, alterado ou de outra conta:** nada é confirmado, e a pessoa é orientada a pedir outro.
- **Pedido de redefinição para e-mail sem conta:** a resposta é igual à de um e-mail com conta.

## 13. Permissões necessárias

Telas de acesso são públicas. As demais exigem conta ativa.

## 14. Dados envolvidos

`users`, `password_reset_tokens` e `sessions`. Ver [../../05-banco-de-dados.md](../../05-banco-de-dados.md).

## 15. Critérios de aceitação

- O estudante cria a conta e entra sem ajuda de um administrador.
- Ninguém vira administrador pelo cadastro público.
- Conta inativa não acessa a plataforma.

Os cenários e os testes que os cobrem estão em [test-cases.md](test-cases.md).

## 16. Dependências

[Cursos](../cursos/spec.md) e [Usuários](../usuarios/spec.md).

## 17. Pendências de definição

- Serviço de e-mail de produção (IMP-07). No ambiente local, o e-mail é gravado em `storage/logs/laravel.log`.
- Alteração de e-mail e senha pela própria pessoa dentro da plataforma. Nome e foto estão em [Conta](../conta/spec.md).
