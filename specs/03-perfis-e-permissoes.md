# StudySpace — Perfis e Permissões

## 1. Situação atual

O controle de perfis e permissões **não está implementado**.

O que existe no código:

- modelo `User` padrão do Laravel com os campos `name`, `email`, `password`, `email_verified_at` e `remember_token`;
- tabelas padrão do Laravel `users`, `password_reset_tokens` e `sessions`;
- configuração de autenticação padrão (`config/auth.php`) com guard `web` (driver `session`, provider `users` baseado em `App\Models\User`);
- nenhuma coluna, tabela, pacote ou classe de papéis/permissões;
- nenhuma rota, controlador ou view de login, registro ou recuperação de senha (**Pendente de definição** — ver [decisions/003-padrao-de-autenticacao.md](decisions/003-padrao-de-autenticacao.md)).

Observação: a view inicial padrão do Laravel verifica a existência das rotas nomeadas `login` e `register` e dos caminhos `/dashboard` e `/register`, porém essas rotas não estão definidas em `routes/web.php`.

## 2. Perfis de usuário

**Pendente de definição.**

Não há documento ou código que defina:

- quais perfis existirão;
- nomes e descrições dos perfis;
- como um perfil é atribuído ou alterado;
- se um usuário pode ter mais de um perfil;
- se permissões variam por curso ou por vínculo acadêmico.

## 3. Níveis de acesso e permissões

**Pendente de definição.**

Itens a definir antes da implementação:

- matriz de permissões por perfil;
- operações sujeitas a autorização (cadastro, edição, exclusão, visualização, administração);
- escopo das permissões (global, por curso, por disciplina, por conteúdo);
- tratamento de acesso negado;
- comportamento de usuários sem perfil atribuído.

## 4. Diretrizes já estabelecidas

Estas diretrizes constam nas instruções do projeto e valem para a futura implementação:

- Utilizar **Policies** do Laravel para autorização.
- Implementar autenticação e autorização adequadas e não desativar mecanismos de segurança para contornar problemas.
- Validar permissões e autorizações em testes.
- Preservar proteção CSRF.
- Nunca expor credenciais ou informações sensíveis.

Detalhamento em [.claude/rules/backend.md](../.claude/rules/backend.md) e [.claude/rules/tests.md](../.claude/rules/tests.md).

## 5. Situação da autenticação

A escolha do padrão de autenticação está registrada como pendência em [decisions/003-padrao-de-autenticacao.md](decisions/003-padrao-de-autenticacao.md). Nenhum kit de autenticação (starter kit) ou pacote adicional de permissões está instalado no projeto.

## 6. Pendências

| Código | Pendência | Documentos afetados |
|---|---|---|
| P-01 | Definir perfis de usuário e níveis de acesso | [03-perfis-e-permissoes.md](03-perfis-e-permissoes.md), [05-banco-de-dados.md](05-banco-de-dados.md) |
| P-02 | Definir padrão de autenticação (cadastro, login, recuperação de senha, verificação de e-mail) | [decisions/003-padrao-de-autenticacao.md](decisions/003-padrao-de-autenticacao.md) |
| P-03 | Definir se permissões são globais ou vinculadas a curso | [02-regras-de-negocio.md](02-regras-de-negocio.md) |
| P-04 | Definir política de auditoria de ações administrativas | — |
