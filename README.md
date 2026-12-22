# StudySpace

Plataforma web de organização acadêmica para estudantes universitários. O estudante cria a conta, escolhe o curso, consulta as disciplinas por período e marca as que está cursando e as que já concluiu. Cada disciplina tem uma página com os materiais, onde ele também guarda os próprios documentos e notas, só para si ou para quem aceitar um convite. Administradores gerenciam cursos, disciplinas, materiais e usuários.

## Tecnologias

PHP 8.4, Laravel 13, MariaDB 11.4.12, Blade, Bootstrap 5, jQuery 4 e Vite.

## Instalação rápida

Com PHP 8.4, Composer, Node.js 22 e MariaDB instalados:

```sh
composer install
cp .env.example .env
php artisan key:generate
```

Crie no MariaDB um banco vazio chamado `studyspace` e informe usuário e senha no `.env`. Depois:

```sh
php artisan migrate
npm install
npm run build
php artisan studyspace:criar-admin
php artisan serve
```

Abra `http://localhost:8000`, entre com o administrador criado e cadastre o primeiro curso. O cadastro de estudantes abre a partir daí.

O passo a passo completo, inclusive no Windows, está em [docs/instalacao.md](docs/instalacao.md).

## Testes

```sh
composer test
```

Os testes também rodam no GitHub Actions a cada pull request, em MariaDB 11.4.12 e SQLite.

## Documentação

- [specs/](specs/00-visao-geral.md): requisitos, regras e decisões.
- [docs/](docs/desenvolvimento.md): instalação, desenvolvimento, implantação e changelog.
