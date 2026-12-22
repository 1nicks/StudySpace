# Plano de Implementação — Conta

> **Status:** Implementado em 22/12/2026, conforme [spec.md](spec.md).

## 1. Componentes

- Migration `add_photo_path_to_users_table`, que só adiciona uma coluna.
- `AccountController`, `AccountPhotoController`, `AccountRequest` e `AccountService`.
- View `account/edit`, componente `avatar` e script `resources/js/photo.js`.

## 2. Decisões técnicas

- **Disco privado:** a foto fica no disco `local` e sai por uma rota autenticada. Não depende de `storage:link`, que no Windows pode exigir permissão especial.
- **Redução no navegador:** dispensa a extensão GD no servidor e faz a foto de celular caber no `upload_max_filesize` padrão do PHP, que é 2 MB.
- **Nome do arquivo:** é sorteado, e a extensão vem do conteúdo.
- **Cache:** o endereço da foto muda a cada troca, então o navegador pode guardá-la sem mostrar a anterior.
- `photo_path` fica fora da atribuição em massa do modelo.

## 3. Testes

Casos em [test-cases.md](test-cases.md). A suíte roda em SQLite na máquina local e em MariaDB 11.4.12 e SQLite no GitHub Actions.

## 4. Pendências

Ver seção 17 de [spec.md](spec.md).
