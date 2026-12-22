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

**Status:** aplicados em `resources/css/app.css`. O arquivo define ainda variáveis derivadas, como `--primary-strong`, que escurece o azul no tema claro para o texto e os botões atingirem contraste adequado.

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

## 4. Estado da interface

| Item | Situação |
|---|---|
| Layout base | `components/layout.blade.php`, com sidebar na área interna e cabeçalho simples nas páginas públicas |
| Temas claro e escuro | Seguem a preferência do sistema, por `data-theme` e `data-bs-theme` em `:root` |
| Paleta e tokens | Aplicados sobre as variáveis do Bootstrap |
| Gradiente da marca | Faixa fina no topo da página |
| Tipografia | Fonte do sistema operacional |
| Páginas de erro | 403, 404, 419, 429, 500 e 503 em português |

## 5. Componentes

| Componente | Uso |
|---|---|
| `layout` | Estrutura das páginas. O atributo `public` dispensa a sidebar |
| `sidebar` e `nav-item` | Navegação da área interna |
| `sidebar-state-script` | Aplica o estado salvo da sidebar antes da primeira pintura |
| `icon` | Ícones em SVG, desenhados no projeto |
| `site-header` | Cabeçalho das páginas públicas |
| `page-header` | Título da página e ação principal |
| `forms.input` e `forms.select` | Campos com rótulo, dica e mensagem de erro |
| `search-form` | Busca das listagens |
| `status-badge` e `status-form` | Situação e botão de ativar ou inativar |
| `error-page` | Páginas de erro, sem depender de sessão |

### 5.1 Navegação

- A sidebar é a navegação principal de quem entrou, estudante ou administrador. As páginas públicas (inicial, entrada, cadastro e senha) não a exibem.
- Mostra apenas os links que o perfil pode usar, conforme as Policies: **Painel** para todos, e **Cursos**, **Disciplinas** e **Usuários** para o administrador.
- A página atual fica destacada e marcada com `aria-current="page"`.
- O nome, o perfil e o botão **Sair** ficam no fim da sidebar.
- A partir de 992 px de largura, fica à esquerda e tem dois estados: aberta, com ícones e textos, e recolhida, uma faixa estreita só com os ícones.
  - Um clique em qualquer ponto fora da sidebar a recolhe. Se o clique for em um link, botão ou campo, a ação dele também acontece.
  - Um clique na sidebar, fora dos links e botões, a abre.
  - Os links e o botão **Sair** funcionam nos dois estados e não alteram a sidebar.
  - O botão no topo dela alterna o estado, com `aria-expanded`. Pelo teclado, só ele abre ou recolhe.
  - Recolhida, cada ícone mostra o nome ao passar o mouse e mantém o texto para leitores de tela.
  - O estado fica salvo no navegador (`localStorage`) e vale para as próximas páginas. Na primeira visita, ela começa aberta.
- Abaixo de 992 px, vira um menu lateral do Bootstrap, aberto pelo botão **Menu** e fechado pelo botão de fechar, pela tecla Esc ou por um toque fora dele.

### 5.2 Comportamentos

Inativar pede confirmação no navegador. O campo de curso some do formulário de usuário quando o perfil é administrador.

## 6. Divergências

DIV-01, DIV-02, DIV-04 e DIV-10 foram resolvidas. Ver [04-arquitetura.md](04-arquitetura.md).

## 7. Pendências de definição

- **Tipografia da marca:** a interface usa a fonte do sistema até haver uma definição.
- **Escolha manual de tema:** hoje o tema segue o sistema, sem botão de troca.
- **Biblioteca de ícones, logo e marca:** a sidebar usa ícones próprios até haver uma definição. O nome aparece apenas como texto.

## 8. Padrões para futuras implementações

Orientações para desenvolvimento de interface estão em [.claude/rules/frontend.md](../.claude/rules/frontend.md).
