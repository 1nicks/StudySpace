# Plano de Implementação — Materiais pessoais

> **Status:** Implementado em 22/12/2026, conforme [spec.md](spec.md).

## 1. Componentes

- Migrations `create_study_items_table` e `create_study_item_shares_table`, que só criam tabelas.
- Modelos `StudyItem` e `StudyItemShare`, enums `StudyItemType` e `ShareStatus`, e `StudyItemFactory`.
- `StudyItemService`, com a organização em pastas, e `StudySharingService`, com o acesso e os convites.
- `StudyItemPolicy` e `StudyItemSharePolicy`.
- Controladores em `Http/Controllers/Study` e Form Requests em `Http/Requests/Study`.
- `MaterialFiles`, dos materiais padrão, com as regras, a gravação e o download de arquivos.
- Views em `resources/views/study` e `resources/views/components/study`.

## 2. Decisões técnicas

- **Tabelas próprias:** separar da `materials` evita que uma consulta de materiais padrão alcance um item pessoal.
- **404 no lugar de 403:** a Policy usa `denyAsNotFound`, para o endereço não revelar que o item existe. A resposta em JSON também é igual.
- **`SoftDeletes`:** o item removido sai de todas as consultas por padrão. Só o item é marcado, e a disponibilidade confere as pastas acima. Restaurar a pasta devolve o conteúdo como estava.
- **Acesso calculado:** o convite fica só no item compartilhado. O acesso ao que está dentro vem das pastas acima, sem cópia de permissões.
- **Mudanças de lugar:** a pasta de destino é conferida com bloqueio da linha do dono, para dois pedidos simultâneos não formarem um ciclo.
- **Convite:** uma linha por pessoa e item, reaproveitada em um novo convite.

- **Mudança de situação do convite:** `changeStatus` relê a linha com bloqueio e só aceita as passagens de `ShareStatus::allowedFrom`. Quem chega tarde recebe 404, como na Policy.
- **Contador do menu:** uma só consulta, que sobe até `StudyItemService::MAX_DEPTH` pastas por junção. A lista completa só é carregada em **Compartilhados**.
- **Espaço da conta:** a soma é conferida com a linha do dono bloqueada, antes de gravar o arquivo.

## 3. Testes

Casos em [test-cases.md](test-cases.md). A suíte roda em SQLite na máquina local e em MariaDB 11.4.12 e SQLite no GitHub Actions.

## 4. Pendências

Ver seção 17 de [spec.md](spec.md).
