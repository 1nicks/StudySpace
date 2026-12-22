# StudySpace — Interface e Identidade Visual

## 1. Identidade visual definida

A identidade visual do StudySpace combina **azul e roxo**, com suporte a temas **escuro** e **claro**.

### 1.1 Tema escuro

| Elemento | Cor |
|---|---|
| Fundo | `#080B18` |
| Superfície | `#12182A` |
| Texto | `#F4F6FF` |
| Azul | `#16A5FF` |
| Roxo | `#8B3DFF` |

### 1.2 Tema claro

| Elemento | Cor |
|---|---|
| Fundo | `#F5F7FC` |
| Superfície | `#FFFFFF` |
| Texto | `#111827` |
| Azul | `#1677FF` |
| Roxo | `#7028D9` |

### 1.3 Gradiente da marca

`linear-gradient(120deg, #16A5FF 0%, #4265FF 50%, #8B3DFF 100%)`

### 1.4 Tokens de cor (variáveis CSS)

As cores são expostas como variáveis CSS associadas ao atributo `data-theme` aplicado em `:root`:

| Variável | Tema escuro (`data-theme="dark"`) | Tema claro (`data-theme="light"`) |
|---|---|---|
| `--bg` | `#080B18` | `#F5F7FC` |
| `--surface` | `#12182A` | `#FFFFFF` |
| `--text` | `#F4F6FF` | `#111827` |
| `--primary` | `#16A5FF` | `#1677FF` |
| `--secondary` | `#8B3DFF` | `#7028D9` |

Seletores de referência:

- `:root[data-theme="dark"]` — tema escuro;
- `:root[data-theme="light"]` — tema claro.

**Status:** definição de tokens confirmada; ainda não aplicada nos arquivos do projeto (`resources/css/app.css` continua com Tailwind e a página inicial não usa esses tokens).

## 2. Princípios de interface

- Aparência moderna, minimalista e tecnológica.
- Suporte aos temas claro e escuro.
- Responsividade e acessibilidade.
- Consistência visual.
- Evitar excesso de gradientes e elementos decorativos.
- Não utilizar emojis na interface.
- Interface e textos em português brasileiro.
- Datas em DD/MM/AAAA, horários em 24 horas, valores em reais (R$).

Fonte: instruções do projeto e `CLAUDE.md`.

## 3. Tecnologias de interface definidas

| Camada | Definição |
|---|---|
| Templates | Laravel Blade |
| Estilização | Bootstrap 5 |
| Scripts | JavaScript |
| Biblioteca JavaScript | jQuery 4.x |
| Estilos | CSS3 |
| Compilação | Vite |

## 4. Estado real da interface

A interface do StudySpace **não está implementada**. O que existe:

| Item | Situação identificada |
|---|---|
| `resources/views/welcome.blade.php` | Página inicial padrão do Laravel (~72 KB), em inglês, com marca e links do Laravel; usa classes Tailwind e CSS de fallback embutido |
| `resources/css/app.css` | Importa Tailwind CSS 4 e define a fonte `Instrument Sans` |
| `resources/js/app.js` | Vazio |
| `vite.config.js` | Plugin Laravel + Tailwind e carregamento da fonte `Instrument Sans` via Bunny |
| Componentes Blade reutilizáveis | Nenhum criado |
| Layout base / cabeçalho / rodapé | Nenhum criado |
| Bootstrap 5 | Não instalado |
| jQuery 4.x | Não instalado |
| Temas claro/escuro | Não implementados |
| Paleta do StudySpace aplicada | Não implementada |

A página inicial verifica a existência das rotas `login` e `register` e referencia `/dashboard` e `/register`, que não existem no projeto.

## 5. Componentes e comportamentos existentes

Não há componentes de interface do StudySpace. O único comportamento de interface existente é a renderização da página padrão do Laravel na rota `/`.

## 6. Divergências

| Código | Divergência |
|---|---|
| DIV-01 | Tailwind CSS 4 instalado/ativo em vez de Bootstrap 5 + jQuery 4.x definidos. Ver [04-arquitetura.md](04-arquitetura.md). |
| DIV-02 | Página inicial usa identidade visual do Laravel e textos em inglês, não a identidade do StudySpace. |
| DIV-10 | Fonte `Instrument Sans` configurada no Vite sem definição na identidade visual do StudySpace. |
| DIV-04 | `.env.example` padrão em inglês; `.env` local define `pt_BR`. |

Nenhuma correção foi realizada; os itens ficam registrados para análise.

## 7. Pendências de definição

- **Tipografia:** não há família de fontes definida para a identidade visual. **Pendente de definição.**
- **Tema padrão:** qual tema é exibido por padrão e como a preferência é persistida. **Pendente de definição.**
- **Catálogo de componentes:** botões, formulários, alertas, navegação, tabelas, ícones etc. **Pendente de definição** (devem ser especificados conforme as funcionalidades forem criadas).
- **Ícones:** biblioteca ou padrão de ícones. **Pendente de definição.**
- **Logo e marca:** arquivos e regras de uso. **Pendente de definição.**
- **Reconciliação de stack de frontend** (DIV-01) antes de implementar novas telas. **Pendente de decisão.**

## 8. Padrões para futuras implementações

Orientações para desenvolvimento de interface estão em [.claude/rules/frontend.md](../.claude/rules/frontend.md).
