# Casos de Teste — Autenticação

> **Status:** Pendente de definição. A funcionalidade não está implementada e as regras de autenticação ainda não foram definidas, portanto não há casos executáveis.

## 1. Casos de teste previstos

Os cenários abaixo deverão ser detalhados após a aprovação de [spec.md](spec.md) e de [../../decisions/003-padrao-de-autenticacao.md](../../decisions/003-padrao-de-autenticacao.md).

| Código | Cenário | Status |
|---|---|---|
| TC-AUT-01 | Cadastro de usuário conforme fluxo definido | Pendente de definição |
| TC-AUT-02 | Login com credenciais válidas | Pendente de definição |
| TC-AUT-03 | Login com credenciais inválidas | Pendente de definição |
| TC-AUT-04 | Logout e invalidação de sessão | Pendente de definição |
| TC-AUT-05 | Recuperação e redefinição de senha | Pendente de definição |
| TC-AUT-06 | Verificação de e-mail (se obrigatória) | Pendente de definição |
| TC-AUT-07 | Acesso a área protegida sem autenticação deve ser negado | Pendente de definição |
| TC-AUT-08 | Acesso a área protegida com perfil sem permissão deve ser negado | Pendente de definição |
| TC-AUT-09 | Validação de entradas e preservação de CSRF | Pendente de definição |
| TC-AUT-10 | Mensagens e telas em português brasileiro | Pendente de definição |

## 2. Requisitos de teste aplicáveis

- Testes de permissões e autorizações são obrigatórios.
- Cobrir cenários alternativos e situações de erro.
- Seguir [.claude/rules/tests.md](../../../.claude/rules/tests.md).
- Não expor credenciais reais nos testes.

## 3. Pendências

- Definir fluxos e regras para transformar os cenários em casos com dados, passos e resultados esperados.
- Definir a estratégia de testes de banco (DIV-05 em [../../04-arquitetura.md](../../04-arquitetura.md)).
