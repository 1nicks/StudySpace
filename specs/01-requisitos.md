# StudySpace — Requisitos

## 1. Convenção de status

As informações deste documento são classificadas como:

- **Confirmado** — decisão já estabelecida nas instruções oficiais do projeto.
- **Identificado no código** — observado diretamente nos arquivos do repositório.
- **Pendente de definição** — informação insuficiente ou ausente.

Inferências não são apresentadas como fatos confirmados.

## 2. Requisitos funcionais

Nenhum requisito funcional detalhado foi especificado ou implementado. As áreas abaixo são declaradas como escopo do produto, com detalhamento pendente.

| Código | Área | Descrição declarada | Status |
|---|---|---|---|
| RF-A01 | Organização acadêmica | Centralizar recursos que auxiliem na organização da vida acadêmica do estudante universitário | Confirmado (escopo); detalhamento pendente |
| RF-A02 | Cursos | Permitir organização independente por curso, com cadastro de diferentes cursos | Confirmado (escopo); regras pendentes |
| RF-A03 | Disciplinas | Permitir cadastro de disciplinas vinculadas aos respectivos cursos | Confirmado (escopo); regras pendentes |
| RF-A04 | Usuários | Gerenciar usuários da plataforma | Confirmado (escopo); regras e perfis pendentes |
| RF-A05 | Organização dos conteúdos | Organizar conteúdos relacionados aos estudos | Confirmado (escopo); regras pendentes |
| RF-A06 | Recursos de estudo | Disponibilizar ferramentas e recursos relacionados aos estudos | Confirmado (escopo); regras pendentes |
| RF-A07 | Administração da plataforma | Permitir a administração da plataforma | Confirmado (escopo); regras pendentes |
| RF-A08 | Permissões e níveis de acesso | Controlar permissões e níveis de acesso | Confirmado (escopo); regras pendentes |
| RF-A09 | Relacionamentos entre os dados | Modelar relacionamentos entre cursos, disciplinas, usuários, conteúdos e recursos | Confirmado (escopo); modelo pendente |

### 2.1 Requisito funcional identificado no código

| Código | Descrição | Status |
|---|---|---|
| RF-I01 | A rota `GET /` retorna a página inicial padrão do Laravel (`welcome`), com HTTP 200 | Identificado no código |
| RF-I02 | A rota `GET /up` disponibiliza verificação de integridade da aplicação | Identificado no código (configuração padrão do Laravel em `bootstrap/app.php`) |

Esses itens correspondem ao esqueleto do framework, não a funcionalidades do produto.

## 3. Requisitos não funcionais

| Código | Categoria | Requisito | Status / Fonte |
|---|---|---|---|
| RNF-01 | Plataforma backend | PHP 8.4.29 | Confirmado (decisão do projeto) |
| RNF-02 | Framework backend | Laravel 13 | Confirmado (decisão do projeto) |
| RNF-03 | Banco de dados | MariaDB 11.4.12 | Confirmado (decisão do projeto) |
| RNF-04 | Armazenamento | Mecanismo InnoDB | Confirmado (decisão do projeto) |
| RNF-05 | Codificação | Conjunto de caracteres `utf8mb4` | Confirmado (decisão do projeto) |
| RNF-06 | Ordenação | Collation `utf8mb4_unicode_ci` | Confirmado (decisão do projeto) |
| RNF-07 | Interface | Laravel Blade | Confirmado (decisão do projeto) |
| RNF-08 | Estilização | Bootstrap 5 | Confirmado (decisão do projeto) |
| RNF-09 | Scripts | JavaScript com biblioteca jQuery 4.x | Confirmado (decisão do projeto) |
| RNF-10 | Folhas de estilo | CSS3 | Confirmado (decisão do projeto) |
| RNF-11 | Compilação de recursos | Vite | Confirmado (decisão do projeto) |
| RNF-12 | Gerenciador PHP | Composer | Confirmado (decisão do projeto) |
| RNF-13 | Controle de versão | Git | Confirmado (decisão do projeto) |
| RNF-14 | Idioma | Interface e documentação em português brasileiro (`pt_BR`) | Confirmado (instruções do projeto) |
| RNF-15 | Localização regional | Fuso America/Sao_Paulo; datas DD/MM/AAAA; horários 24 h; moeda R$; configuração regional `pt_BR` | Confirmado (instruções do projeto) |
| RNF-16 | Identidade visual | Temas claro e escuro com paleta azul/roxo definida | Confirmado — ver [06-interface-e-identidade-visual.md](06-interface-e-identidade-visual.md) |
| RNF-17 | Acessibilidade e responsividade | Interface responsiva e acessível, com consistência visual e sem emojis | Confirmado (instruções do projeto) |
| RNF-18 | Segurança | Validar entradas, preservar proteção CSRF, implementar autenticação e autorização, prevenir SQL Injection e XSS, proteger informações sensíveis e não expor credenciais | Confirmado (instruções do projeto) |
| RNF-19 | Qualidade | Priorizar usabilidade, segurança, desempenho, organização e facilidade de manutenção | Confirmado (instruções do projeto) |
| RNF-20 | Banco local | O ambiente local deve manter a mesma versão do banco de produção | Confirmado (instruções do projeto) |

### 3.1 Pendências de requisitos não funcionais

- **Compatibilidade de ambiente:** divergências entre o ambiente configurado no código e as decisões acima (Tailwind no lugar de Bootstrap/jQuery; fuso UTC no `config/app.php`; SQLite nos testes e no `.env.example`) estão registradas em [04-arquitetura.md](04-arquitetura.md).
- **Metas quantitativas** de desempenho, disponibilidade, navegadores suportados e acessibilidade (nível de conformidade) não foram definidas — **Pendente de definição**.

## 4. Requisitos de processo

- Toda funcionalidade deve seguir o ciclo SDD: SPEC → PLAN → IMPLEMENT → TEST → REVIEW → DOCUMENT ([00-visao-geral.md](00-visao-geral.md)).
- Cada funcionalidade especificada deve possuir `spec.md`, `plan.md` e `test-cases.md` ([features/README.md](features/README.md)).
- A documentação deve representar o comportamento efetivamente implementado.

## 5. Referências relacionadas

- Regras de negócio: [02-regras-de-negocio.md](02-regras-de-negocio.md)
- Perfis e permissões: [03-perfis-e-permissoes.md](03-perfis-e-permissoes.md)
- Arquitetura e divergências: [04-arquitetura.md](04-arquitetura.md)
- Banco de dados: [05-banco-de-dados.md](05-banco-de-dados.md)
