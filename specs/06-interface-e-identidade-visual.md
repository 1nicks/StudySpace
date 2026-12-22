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

O gradiente não é usado como enfeite. Ele aparece como a escala de cor da grade curricular: o primeiro período é azul, o último é roxo, e os do meio ficam entre os dois.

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

**Status:** aplicados em `resources/css/app.css`, com os valores exatos da tabela. As demais cores são derivadas deles, e só o vermelho de erro (`--danger`) é próprio.

### 1.5 Papel de cada cor

| Cor | Papel |
|---|---|
| Roxo (`--secondary`) | Ação principal da página. Só botões principais e caixas marcadas usam roxo cheio, além dos blocos concluídos da grade, conforme o item 1.7 |
| Azul (`--primary`) | Onde a pessoa está: item atual do menu, aba escolhida, foco, sublinhado dos links e situação ativa |
| Do azul ao roxo | Posição do período na grade curricular |

O azul do tema claro não tem contraste suficiente para texto pequeno. Por isso ele aparece em sublinhados, marcadores e contornos, e o texto dos links usa a cor do texto.

### 1.6 Tipografia

- **Família única:** Archivo, da Omnibus-Type, com licença SIL OFL 1.1. O arquivo e a licença ficam em `resources/fonts/archivo`, servidos pela própria aplicação.
- **A largura da letra separa os papéis:** larga (116% a 122%) nos títulos, normal no texto e estreita (88%) nos blocos da grade, onde o espaço é pouco.
- Números de horas, datas e quantidades usam algarismos de largura fixa.

### 1.7 A grade curricular

É o elemento central da interface, porque é assim que um curso universitário já se organiza.

- Uma coluna por período, um bloco por disciplina.
- A altura do bloco acompanha a carga horária. Disciplina sem carga horária usa a altura mínima e diz isso no texto.
- A cor da coluna segue a escala do item 1.3. Disciplinas sem período ficam em cinza, no fim.
- Aparece inteira no painel do estudante, como exemplo na página inicial e nas telas de acesso, e em miniatura no painel do administrador.
- No celular, o painel do estudante empilha os períodos. Os textos dizem tudo o que a cor e a altura mostram.
- No painel do estudante, a grade se preenche conforme ele avança. Nenhuma situação depende só da cor:

| Situação | Bloco | Texto e botão |
|---|---|---|
| Não cursada | Tom claro da cor do período | Nenhum botão marcado |
| Cursando | Tom claro com contorno na cor do período | "Cursando" e botão do círculo pela metade marcado |
| Concluída | Preenchido com a cor do período | "Concluída" e botão do visto marcado |

- O preenchimento escurece no tema claro e clareia no tema escuro, para manter o contraste do texto.

### 1.8 Logo

A logo é um livro aberto em gradiente, do azul ao roxo, acima do nome StudySpace. Há uma versão para cada tema, e cada uma tem as próprias cores e letras.

| Versão | Arquivos em `resources/images` | Onde aparece |
|---|---|---|
| Completa | `logo-light.webp` e `logo-dark.webp` | Cabeçalho das páginas públicas, sidebar aberta, menu do celular e páginas de erro |
| Só o livro | `symbol-light.webp` e `symbol-dark.webp` | Sidebar recolhida e topo do celular |
| Ícone da aba | `favicon-light.png`, `favicon-dark.png` e `favicon.ico`, em `public` | Aba do navegador |
| E-mail | `logo-email.png`, em `public` | Cabeçalho dos e-mails |

- Os arquivos foram recortados das artes originais, com fundo transparente e sem margem. Não redesenhe, não troque as cores e não mude a posição do nome em relação ao livro.
- O componente `logo` escolhe a versão pelos tokens `--logo` e `--symbol`, que mudam com `data-theme`. O ícone da aba segue a preferência do sistema.
- O nome StudySpace acompanha a imagem em texto, para leitores de tela.
- No e-mail, a logo é sempre a versão clara, em PNG e com o fundo do próprio e-mail (`#fafafa`), porque nem todo leitor aceita WebP ou segue o tema. O cabeçalho fica em `resources/views/vendor/mail/html/header.blade.php`. Quando o leitor bloqueia imagens, aparece o nome em texto.
- No meio das frases, o nome aparece em texto comum.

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
| Gradiente da marca | Escala de cor da grade curricular |
| Logo | Aplicada nos dois temas, conforme o item 1.8 |
| Tipografia | Archivo, conforme o item 1.6 |
| Movimento | A grade da página inicial se monta ao abrir e ao trocar de exemplo. Quem pede menos movimento no sistema não vê a animação |
| Páginas de erro | 403, 404, 419, 429, 500 e 503 em português |

## 5. Componentes

| Componente | Uso |
|---|---|
| `layout` | Estrutura das páginas. O atributo `public` dispensa a sidebar |
| `sidebar` e `nav-item` | Navegação da área interna |
| `sidebar-state-script` | Aplica o estado salvo da sidebar antes da primeira pintura |
| `logo` | Logo completa ou, com o atributo `symbol`, só o livro |
| `favicon` | Ícone da aba, em uma versão por tema |
| `icon` | Ícones em SVG, desenhados no projeto |
| `site-header` | Cabeçalho das páginas públicas |
| `auth-page` | Telas de entrada, cadastro e senha, com a grade de exemplo ao lado no computador |
| `grade` | Grade curricular completa |
| `enrollment-form` | Botões **Cursando** e **Concluída** de um bloco da grade |
| `current-subjects` | Lista **Cursando agora**, acima da grade |
| `mini-grade` | Miniatura decorativa da grade, sempre com os números em texto ao lado |
| `empty-state` | Tela vazia ou de erro: diz o que falta e oferece o próximo passo |
| `avatar` | Foto da pessoa ou, sem foto, as iniciais do primeiro e do último nome |
| `page-header` | Título da página e ação principal |
| `forms.input`, `forms.select` e `forms.textarea` | Campos com rótulo, dica e mensagem de erro |
| `search-form` | Busca das listagens |
| `status-badge` e `status-form` | Situação e botão de ativar ou inativar |
| `move-form` | Botões de subir e descer uma linha na ordem |
| `study.*` | Itens pessoais: lista, caminho de pastas, botões de criar e remover |
| `error-page` | Páginas de erro, sem depender de sessão |

### 5.1 Navegação

- A sidebar é a navegação principal de quem entrou, estudante ou administrador. As páginas públicas (inicial, entrada, cadastro e senha) não a exibem.
- No topo, a logo leva ao **Painel**. Recolhida, a sidebar mostra só o livro.
- Mostra apenas os links que o perfil pode usar, conforme as Policies: **Painel** e **Compartilhados** para todos, e **Cursos**, **Disciplinas** e **Usuários** para o administrador.
- A página atual fica destacada e marcada com `aria-current="page"`.
- A foto ou as iniciais, o nome e o perfil ficam no fim da sidebar e abrem **Minha conta**. O botão **Sair** vem logo abaixo.
- Recolhida, a sidebar mantém o quadro da foto, na mesma coluna dos ícones.
- A partir de 992 px de largura, fica à esquerda e tem dois estados: aberta, com ícones e textos, e recolhida, uma faixa estreita só com os ícones.
  - Um clique em qualquer ponto fora da sidebar a recolhe. Se o clique for em um link, botão ou campo, a ação dele também acontece.
  - Um clique na sidebar, fora dos links e botões, a abre.
  - Os links e o botão **Sair** funcionam nos dois estados e não alteram a sidebar.
  - O botão no topo dela alterna o estado, com `aria-expanded`. Pelo teclado, só ele abre ou recolhe.
  - Recolhida, cada ícone mostra o nome ao passar o mouse e mantém o texto para leitores de tela.
  - O estado fica salvo no navegador (`localStorage`) e vale para as próximas páginas. Na primeira visita, ela começa aberta.
- Abaixo de 992 px, vira um menu lateral do Bootstrap, aberto pelo botão **Menu** e fechado pelo botão de fechar, pela tecla Esc ou por um toque fora dele.

### 5.2 Foto da conta

Usa o mesmo quadro de cantos curtos dos blocos da grade. As iniciais ficam em cinza, como as disciplinas sem período, porque azul e roxo já têm papel definido (item 1.5). Uma foto que não é quadrada é recortada no centro.

### 5.3 Comportamentos

O painel do administrador resume os totais ativos em uma frase, com links, e mostra a grade de até 8 cursos.

No painel do estudante, os botões da grade são de alternar: marcam, trocam ou desfazem a situação com um clique, e informam o estado por `aria-pressed`. A página não recarrega, a rolagem e o foco ficam onde estavam, e a mudança é anunciada para leitores de tela. Sem JavaScript, o formulário é enviado e a página volta no mesmo bloco.

As grades de exemplo das páginas públicas ficam em `app/Support/ExampleGrades.php`. São ilustrativas e não vêm do banco.

No painel do estudante, o nome de cada disciplina na grade abre a página dela, e o bloco mostra quantos materiais há. O cabeçalho dessa página repete a cor do período. Texto com mais de 600 caracteres abre a pedido, e link externo abre em nova aba.

A mesma página tem a seção **Meus materiais**, com os itens pessoais. Cada item diz quem o vê, em texto e com o marcador de situação. No celular, as ações descem para baixo do nome.

O formulário de material mostra só o campo do tipo escolhido e avisa antes do envio quando o arquivo passa do limite.

Inativar pede confirmação no navegador. O campo de curso some do formulário de usuário quando o perfil é administrador.

## 6. Divergências

DIV-01, DIV-02, DIV-04 e DIV-10 foram resolvidas. Ver [04-arquitetura.md](04-arquitetura.md).

## 7. Pendências de definição

- **Escolha manual de tema:** hoje o tema segue o sistema, sem botão de troca.
- **Biblioteca de ícones:** a sidebar usa ícones próprios até haver uma definição.

## 8. Padrões para futuras implementações

Orientações para desenvolvimento de interface estão em [.claude/rules/frontend.md](../.claude/rules/frontend.md).
