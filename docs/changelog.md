# Changelog

Todas as alterações relevantes do StudySpace devem ser registradas neste arquivo.
Formato de data: DD/MM/AAAA.

## [Logo] — 22/12/2026

### Adicionado

- Logo do StudySpace no cabeçalho das páginas públicas, na sidebar e no menu do celular, com uma versão para cada tema.
- Livro da logo na sidebar recolhida, no topo do celular e no ícone da aba.
- Logo nas páginas de erro e no cabeçalho dos e-mails.

### Alterado

- O nome em texto deu lugar à logo. Ele continua disponível para leitores de tela.

Não há migration. Exige `npm run build`.

## [Segurança do compartilhamento e limites] — 22/12/2026

### Adicionado

- Confirmação de e-mail por link, enviado no cadastro e disponível em **Compartilhados**.
- Limite de 500 MB por conta para documentos pessoais, contando os removidos (`STUDY_STORAGE_QUOTA_MB`).
- Limite de 50 entradas erradas por IP a cada 10 minutos, somando todas as contas.
- Decisão [DEC-009](../specs/decisions/009-confirmacao-de-email-e-limites.md).

### Alterado

- Só quem confirmou o e-mail recebe convites e abre o que foi compartilhado. As contas que já existem também precisam confirmar, e o que tinham aceitado volta quando confirmam.
- O contador de convites do menu usa uma só consulta.

### Corrigido

- Um aceite simultâneo não desfaz mais a retirada do acesso.

Não há migration. O compartilhamento passa a depender do envio de e-mail.

## [Materiais pessoais] — 22/12/2026

### Adicionado

- Cada estudante guarda pastas, documentos e notas em cada disciplina, vistos só por ele.
- Convite por e-mail para ver um item. O conteúdo só abre depois do aceite, e quem aceita não edita.
- Página **Compartilhados comigo**, com os convites e os itens aceitos, e contador no menu.
- Lista de removidos por disciplina, com restauração.
- Tabelas `study_items` e `study_item_shares`. Exige `php artisan migrate`.

## [Materiais padrão] — 22/12/2026

### Adicionado

- O administrador publica links, arquivos e textos em cada disciplina, define a ordem e inativa o que não deve aparecer.
- Página da disciplina para o estudante, aberta pela grade, com os materiais ativos e o download dos arquivos.
- Tabela `materials`. Exige `php artisan migrate`.

## [Progresso do estudante] — 22/12/2026

### Adicionado

- O estudante marca na grade as disciplinas que está cursando e as que concluiu, de qualquer período e em qualquer ordem.
- Lista **Cursando agora** e total de disciplinas e horas concluídas no painel do estudante.
- Tabela `enrollments`. Exige `php artisan migrate`.
- Decisão [DEC-006](../specs/decisions/006-progresso-do-estudante.md).

## [Conta] — 22/12/2026

### Adicionado

- Página **Minha conta**, aberta pelo nome na sidebar, onde estudantes e administradores alteram o nome e adicionam, trocam ou removem a foto.
- Foto, ou as iniciais do nome, na sidebar aberta, recolhida e no menu do celular.
- Coluna `photo_path` em `users`. Exige `php artisan migrate`.
- Página de erro para envio acima do limite do servidor (413).

## [Grade de Sistemas de Informação] — 22/12/2026

### Adicionado

- Comando `php artisan studyspace:cadastrar-grade sistemas-de-informacao`, que cadastra o curso e as 52 disciplinas da matriz curricular da Unoeste, com período e carga horária.

## [Identidade visual] — 22/12/2026

### Adicionado

- Grade curricular no painel do estudante, na página inicial e, em miniatura, no painel do administrador.
- Fonte Archivo, servida pela aplicação.
- Orientação do próximo passo nas telas vazias e de erro.

### Alterado

- Todas as telas refeitas a partir da especificação de interface. O roxo passou a marcar a ação principal, e o azul voltou ao valor exato definido.
- O gradiente deixou o topo da página e virou a escala de cor dos períodos.

## [Sidebar recolhível] — 22/12/2026

### Adicionado

- A sidebar recolhe com um clique fora dela e abre com um clique nela, fora dos links e botões. Recolhida, mostra só os ícones.
- Botão para alternar a sidebar pelo teclado, e estado mantido entre as páginas.

## [Sidebar] — 22/12/2026

### Adicionado

- Sidebar como navegação principal de estudantes e administradores, com menu lateral no celular.

### Alterado

- O menu do topo saiu da área interna. As páginas públicas mantêm um cabeçalho simples.

## [Primeira versão] — 22/12/2026

### Adicionado

- Cadastro do próprio estudante, entrada, saída e redefinição de senha.
- Perfis de estudante e administrador, com Policies.
- Gestão de cursos, disciplinas e usuários, com inativação no lugar de exclusão.
- Painel do estudante, com as disciplinas do curso por período, e painel do administrador.
- Comando `php artisan studyspace:criar-admin`.
- Temas claro e escuro, conforme a preferência do sistema.
- Mensagens do framework e páginas de erro em português.
- Testes automatizados no GitHub Actions, em MariaDB 11.4.12 e SQLite.
- Decisão [DEC-005](../specs/decisions/005-regras-iniciais-do-dominio.md).

### Alterado

- Bootstrap 5 e jQuery 4 no lugar do Tailwind.
- Configuração padrão em `pt_BR`, `America/Sao_Paulo` e MariaDB com InnoDB.
- Especificações, README e documentação atualizados conforme a implementação.

### Removido

- Página inicial e testes de exemplo do Laravel.
- Usuário de teste do `DatabaseSeeder`.

## [Documentação inicial] — 22/12/2026

### Adicionado

- Documentação de especificação em `specs/`:
  - `00-visao-geral.md`
  - `01-requisitos.md`
  - `02-regras-de-negocio.md`
  - `03-perfis-e-permissoes.md`
  - `04-arquitetura.md`
  - `05-banco-de-dados.md`
  - `06-interface-e-identidade-visual.md`
  - `features/README.md`
  - especificações preliminares de funcionalidades:
    - `features/autenticacao/` (`spec.md`, `plan.md`, `test-cases.md`)
    - `features/cursos/` (`spec.md`, `plan.md`, `test-cases.md`)
    - `features/disciplinas/` (`spec.md`, `plan.md`, `test-cases.md`)
    - `features/usuarios/` (`spec.md`, `plan.md`, `test-cases.md`)
- Registros de decisão em `specs/decisions/`:
  - `001-escolha-do-laravel.md`
  - `002-escolha-do-mariadb.md`
  - `003-padrao-de-autenticacao.md` (pendente de definição)
  - `004-organizacao-das-funcionalidades.md`
- Regras de desenvolvimento em `.claude/rules/`:
  - `backend.md`
  - `frontend.md`
  - `database.md`
  - `tests.md`
- Documentação operacional em `docs/`:
  - `instalacao.md`
  - `desenvolvimento.md`
  - `implantacao.md`
  - `changelog.md`

### Alterado

- Nenhum arquivo de código, configuração ou documento preexistente do sistema foi alterado.
- Os arquivos `.md` que existiam vazios em `docs/`, `specs/decisions/` e `.claude/rules/` foram preenchidos.

### Observações

- Tokens de cor documentados em [../specs/06-interface-e-identidade-visual.md](../specs/06-interface-e-identidade-visual.md) (`--bg`, `--surface`, `--text`, `--primary`, `--secondary`, com `data-theme` `dark`/`light`).
- A documentação registra o estado real do repositório: esqueleto Laravel 13 sem funcionalidades de negócio implementadas.
- Divergências e pendências identificadas foram registradas em [../specs/04-arquitetura.md](../specs/04-arquitetura.md) e nos demais documentos de especificação.

## Histórico anterior do repositório

Registros de commits existentes antes do início desta documentação:

- **22/12/2026** — `39a37f4` — `FEAT: install laravel` (instalação do esqueleto Laravel)
- **22/12/2026** — `7a831af` — `first commit`
