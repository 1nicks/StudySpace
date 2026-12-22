# DEC-009 — Confirmação de e-mail no compartilhamento e limites de uso

## 1. Identificador

DEC-009

## 2. Título

Confirmação de e-mail para receber convites, espaço por conta e limite de entradas por IP

## 3. Contexto

A [DEC-003](003-padrao-de-autenticacao.md) dispensou a verificação de e-mail antes de existir compartilhamento. Com a [DEC-008](008-materiais-pessoais.md), o e-mail passou a definir quem recebe um convite, sem que o cadastro prove de quem ele é. A mesma revisão mostrou que não havia limite de espaço por conta nem limite de entradas erradas por IP. Em 22/12/2026, o responsável pelo projeto pediu a correção desses pontos.

## 4. Decisão tomada

1. **Confirmação de e-mail:** só quem confirmou o e-mail vê convites, responde a eles e abre o que foi compartilhado.
2. **Espaço por conta:** há um limite para os documentos pessoais.
3. **Entradas erradas por IP:** há um limite que soma todas as contas, além do limite por conta.

Detalhes definidos durante a implementação, que podem ser revistos:

- a confirmação não é exigida para entrar nem para usar os próprios itens;
- as contas que já existem também precisam confirmar. O acesso que elas já tinham aceitado fica suspenso até lá, sem perder o convite;
- trocar o e-mail de uma conta desfaz a confirmação;
- 500 MB por conta, em `STUDY_STORAGE_QUOTA_MB`, contando os documentos removidos;
- 50 entradas erradas por IP a cada 10 minutos, em `AUTH_LOGIN_IP_MAX_FAILURES` e `AUTH_LOGIN_IP_DECAY_SECONDS`.

**Status:** correção pedida pelo responsável. Os detalhes acima são padrões da implementação e podem ser revistos.

## 5. Justificativa

Exigir a confirmação só no compartilhamento fecha a falha sem impedir ninguém de entrar. Confirmar automaticamente as contas antigas manteria a falha para elas, porque o e-mail delas nunca foi provado.

Os removidos contam no espaço porque continuam no disco. Sem isso, enviar e remover em sequência passaria do limite.

O limite por IP é bem maior que o limite por conta porque uma rede de faculdade costuma usar um só IP para muitas pessoas.

## 6. Consequências

- O compartilhamento passa a depender do envio de e-mail em produção (IMP-07).
- Atrás de um proxy, a aplicação precisa reconhecer o IP e o protocolo originais. Ver [../../docs/implantacao.md](../../docs/implantacao.md).
- Quem enche o espaço não consegue liberá-lo sozinho, porque remover não apaga (RN-06 e RN-23). A exclusão definitiva continua pendente e exige nova decisão.
- As notas não entram na conta do espaço.

## 7. Referências

- [../02-regras-de-negocio.md](../02-regras-de-negocio.md)
- [../features/autenticacao/spec.md](../features/autenticacao/spec.md)
- [../features/materiais-pessoais/spec.md](../features/materiais-pessoais/spec.md)
