# StudySpace — Arquitetura

## 1. Tecnologias definidas

Decisões já estabelecidas para o projeto:

| Camada | Tecnologia | Versão / padrão |
|---|---|---|
| Linguagem backend | PHP | 8.4.29 |
| Framework | Laravel | 13 |
| Gerenciador de dependências PHP | Composer | — |
| Banco de dados | MariaDB | 11.4.12 |
| Mecanismo de armazenamento | InnoDB | — |
| Charset / Collation | `utf8mb4` / `utf8mb4_unicode_ci` | — |
| Interface | Laravel Blade | — |
| Estilização | Bootstrap 5 | — |
| JavaScript | JavaScript | — |
| Biblioteca JavaScript | jQuery | 4.x |
| Estilos | CSS3 | — |
| Compilação de recursos | Vite | — |
| Controle de versão | Git | — |
| Arquitetura de aplicação | MVC | — |

## 2. Estado do repositório

### 2.1 Estrutura

```
app/
  Console/Commands/CreateAdministrator.php   (cria o primeiro administrador)
  Console/Commands/RegisterCurriculum.php    (cadastra curso e disciplinas de uma grade)
  Enums/UserRole.php                         (perfis)
  Enums/EnrollmentStatus.php                 (situação da disciplina para o estudante)
  Http/Controllers/Auth/                     (cadastro, entrada e senha)
  Http/Controllers/Admin/                    (cursos, disciplinas e usuários)
  Http/Controllers/DashboardController.php   (painel do estudante e do administrador)
  Http/Controllers/EnrollmentController.php  (marcação de cursando e concluída)
  Http/Controllers/AccountController.php     (nome e foto da própria conta)
  Http/Controllers/AccountPhotoController.php (entrega e remoção da própria foto)
  Http/Controllers/SubjectController.php     (página da disciplina para o estudante)
  Http/Controllers/MaterialDownloadController.php (entrega do arquivo de um material)
  Http/Controllers/Study/                    (itens pessoais, acesso e convites recebidos)
  Http/Middleware/EnsureUserIsActive.php     (encerra a sessão de conta inativa)
  Http/Requests/                             (validação)
  Models/                                    (User, Course, Subject e Enrollment)
  Policies/                                  (autorização)
  Services/UserService.php                   (regra que liga perfil e curso)
  Services/CurriculumService.php             (leitura e cadastro das grades)
  Services/AccountService.php                (nome e arquivo da foto da conta)
  Services/MaterialService.php               (cadastro, arquivo e ordem dos materiais)
  Services/StudyItemService.php              (pastas, documentos e notas pessoais)
  Services/StudySharingService.php           (convites e acesso aos itens pessoais)
  Support/MaterialFiles.php                  (formatos, limite, gravação e download dos arquivos)
config/studyspace.php                        (limite de espaço dos documentos pessoais)
database/grades/                             (grades curriculares prontas)
lang/pt_BR/                                  (mensagens do framework)
resources/css/app.css                        (tokens da identidade visual e Bootstrap)
resources/images/                            (logo e livro, em uma versão por tema)
resources/views/vendor/mail/                 (cabeçalho dos e-mails, com a logo)
resources/js/app.js                          (Bootstrap e jQuery)
resources/js/progress.js                     (marcação sem recarregar a página)
resources/js/photo.js                        (prévia e redução da foto antes do envio)
storage/app/private/account-photos/          (fotos das contas, fora do Git)
resources/views/components/                  (layout e componentes reutilizáveis)
routes/web.php                               (rotas em português)
.github/workflows/testes.yml                 (testes a cada pull request)
```

### 2.2 Rotas e fluxo de requisição

- `/`: página inicial.
- `/cadastro`, `/entrar`, `/sair`, `/esqueci-a-senha` e `/redefinir-senha`: acesso.
- `/confirmar-email` e `/confirmar-email/{id}/{hash}`: pedido e abertura do link de confirmação, para quem está conectado.
- `/painel`: painel, com conteúdo conforme o perfil.
- `/painel/disciplinas/{disciplina}`: recebe a marcação do estudante (`PATCH`).
- `/conta` e `/conta/foto`: nome e foto de quem está conectado.
- `/disciplinas/{id}`: disciplina e materiais, para estudantes do curso.
- `/materiais/{id}/arquivo`: download, depois da Policy.
- `/disciplinas/{id}/meus-materiais` e `/meus-materiais/{id}`: itens pessoais, para o dono e para quem aceitou um convite.
- `/compartilhados`: convites recebidos e itens aceitos.
- `/admin/cursos`, `/admin/disciplinas` e `/admin/usuarios`: gestão, protegida por Policies.
- `/admin/disciplinas/{id}/materiais` e `/admin/materiais/{id}`: gestão dos materiais.
- `/up`: verificação de integridade.

A requisição passa por Form Request (validação), Policy (autorização) e controlador. Regras compartilhadas ficam em `app/Services`.

### 2.3 Integração contínua

O GitHub Actions instala o projeto com PHP 8.4, verifica o estilo com Pint, aplica e desfaz as migrations em MariaDB 11.4.12 e executa os testes em MariaDB e em SQLite.

## 3. Divergências

| Código | Divergência | Situação |
|---|---|---|
| DIV-01 | Tailwind no lugar de Bootstrap 5 e jQuery 4 | Resolvida |
| DIV-02 | Página inicial padrão do Laravel, em inglês | Resolvida |
| DIV-03 | Fuso fixo em UTC em `config/app.php` | Resolvida: lê `APP_TIMEZONE`, com `America/Sao_Paulo` como padrão |
| DIV-04 | `.env.example` em inglês e com SQLite | Resolvida |
| DIV-05 | Testes em SQLite, sem paridade com produção | Resolvida: o GitHub Actions também testa em MariaDB 11.4.12. O `phpunit.xml` continua com SQLite para a máquina local |
| DIV-06 | `.env` com `DB_CONNECTION=mysql` | Resolvida no `.env.example`, que usa `mariadb`. O `.env` de cada máquina precisa ser ajustado |
| DIV-07 | `composer.json` exige PHP `^8.3`, mas o `composer.lock` tem pacotes que exigem 8.4.1 ou superior. `AGENTS.md` pede o `laravel/boost`, que não está instalado | Pendente de decisão. Use PHP 8.4 |
| DIV-08 | `CLAUDE.md` cita `CHANGELOG.md` na raiz, e o arquivo está em `docs/changelog.md` | Pendente de decisão |
| DIV-09 | `CLAUDE.md` menciona Pest, e apenas PHPUnit está instalado | Mantido PHPUnit |
| DIV-10 | Fonte `Instrument Sans` sem definição na identidade visual | Resolvida: a interface usa a fonte do sistema |

## 4. Padrões arquiteturais definidos

- Respeitar as convenções oficiais do Laravel.
- Controladores objetivos; regras de negócio em classes apropriadas.
- Form Requests para validação quando necessário.
- Policies para autorização.
- Eloquent ORM para persistência.
- Migrations para alterações estruturais.
- Componentes Blade reutilizáveis.
- Evitar duplicação e abstrações desnecessárias.
- Não modificar arquivos internos do Laravel ou dependências sem necessidade justificada.
- Não introduzir novas tecnologias ou dependências sem justificativa técnica.

Detalhamento operacional em [.claude/rules/backend.md](../.claude/rules/backend.md) e [.claude/rules/frontend.md](../.claude/rules/frontend.md).

## 5. Decisões relacionadas

- [decisions/001-escolha-do-laravel.md](decisions/001-escolha-do-laravel.md)
- [decisions/002-escolha-do-mariadb.md](decisions/002-escolha-do-mariadb.md)
- [decisions/003-padrao-de-autenticacao.md](decisions/003-padrao-de-autenticacao.md)
- [decisions/004-organizacao-das-funcionalidades.md](decisions/004-organizacao-das-funcionalidades.md)
- [decisions/005-regras-iniciais-do-dominio.md](decisions/005-regras-iniciais-do-dominio.md)
- [decisions/006-progresso-do-estudante.md](decisions/006-progresso-do-estudante.md)
- [decisions/007-materiais-padrao.md](decisions/007-materiais-padrao.md)
- [decisions/008-materiais-pessoais.md](decisions/008-materiais-pessoais.md)
- [decisions/009-confirmacao-de-email-e-limites.md](decisions/009-confirmacao-de-email-e-limites.md)

## 6. Pendências de definição

- Política de implantação e ambientes (ver [docs/implantacao.md](../docs/implantacao.md)).
