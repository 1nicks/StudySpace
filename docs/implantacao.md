# Implantação em Produção

## 1. Situação

**Pendente de definição.**

O projeto **não possui processo de implantação definido**. Foram verificados no repositório e não existem:

- `Dockerfile` ou arquivos de container;
- publicação automática (o GitHub Actions apenas executa os testes);
- arquivo `.env.production` ou `.env.production.example`;
- documentação ou script de deploy;
- configuração de servidor web, PHP-FPM, fila ou agendador;
- definição de servidor, domínio, certificado TLS ou política de backup.

Conforme as instruções do projeto, procedimentos só devem ser documentados quando houver informações suficientes para descrevê-los corretamente. Por isso, este documento registra o estado atual e as decisões necessárias, sem propor um passo a passo não aprovado.

## 2. Elementos já conhecidos que afetam a implantação

| Elemento | Situação atual |
|---|---|
| PHP | 8.4.29 definido; o servidor de produção deve atender a essa versão |
| Laravel | 13 (`composer.json` exige `^8.3` e `^13.17`) |
| Banco de dados | MariaDB 11.4.12, InnoDB, `utf8mb4`, `utf8mb4_unicode_ci`; produção deve usar a mesma versão do ambiente local |
| Fuso e idioma | `America/Sao_Paulo` e `pt_BR` padrões em `config/app.php` |
| Sessão, cache e fila | `.env` local usa `database` para sessão, cache e fila (`sessions`, `cache`, `jobs`), o que exige essas tabelas no banco de produção |
| Armazenamento de arquivos | `FILESYSTEM_DISK=local` no `.env` local; `config/filesystems.php` contém disco `local` e `s3` — estratégia de produção pendente. As fotos das contas ficam em `storage/app/private/account-photos`, os arquivos dos materiais padrão, em `storage/app/private/materials`, e os documentos pessoais, em `storage/app/private/study-items`. As três pastas precisam entrar no backup |
| E-mail | A redefinição de senha e a confirmação de e-mail dependem dele. Sem envio, ninguém confirma a conta nem recebe o que é compartilhado. A logo do e-mail é carregada do endereço em `APP_URL`, que precisa ser público. `.env` local usa `MAIL_MAILER=log` e remetente `noreply@studyspace.local`; configuração de produção pendente |
| Build de recursos | `npm run build` gera `public/build` (ignorado pelo Git); o processo precisa garantir o build no deploy |
| Proxy ou balanceador | Se houver um na frente da aplicação, configure os proxies confiáveis do Laravel (`trustProxies` em `bootstrap/app.php`). Sem isso, todos dividem o mesmo limite de entradas por IP, e os links assinados de confirmação podem ser recusados em HTTPS |
| Limites | `STUDY_STORAGE_QUOTA_MB` (500), `AUTH_LOGIN_IP_MAX_FAILURES` (50) e `AUTH_LOGIN_IP_DECAY_SECONDS` (600). Sem as variáveis, valem esses padrões |
| Dependências | `vendor/` é ignorado pelo Git; o deploy precisa instalar dependências via Composer |
| Ambiente | `.env` é ignorado pelo Git; variáveis de produção devem ser fornecidas pelo servidor |

## 3. Decisões necessárias antes de documentar o processo

| Código | Decisão pendente | Documentos afetados |
|---|---|---|
| IMP-01 | Infraestrutura e servidor de hospedagem (provedor, sistema operacional, servidor web, PHP-FPM) | Este documento |
| IMP-02 | Estratégia de CI/CD e responsável pela publicação | Este documento |
| IMP-03 | Como as variáveis de produção serão fornecidas e protegidas | Este documento, [instalacao.md](instalacao.md) |
| IMP-04 | Estratégia de banco em produção (provisionamento, migrations, backup e restauração) | Este documento, [../specs/05-banco-de-dados.md](../specs/05-banco-de-dados.md) |
| IMP-05 | Configuração de fila (worker) e agendador, considerando `QUEUE_CONNECTION=database` | Este documento |
| IMP-06 | Armazenamento de arquivos enviados (disco local ou S3) | Este documento |
| IMP-07 | Serviço de e-mail de produção | Este documento |
| IMP-08 | Monitoramento, logs, alertas e política de retenção | Este documento |
| IMP-09 | Política de backup, recuperação e janela de manutenção | Este documento |
| IMP-10 | Processo de rollback | Este documento |
| IMP-11 | Resolução das divergências que restam (DIV-07 e DIV-08) | [../specs/04-arquitetura.md](../specs/04-arquitetura.md) |

## 4. Observação

Enquanto as decisões acima não forem tomadas e registradas, nenhum procedimento de implantação deve ser considerado oficial.
