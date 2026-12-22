# Regras de Frontend

## 1. Tecnologias definidas

- Laravel Blade (templates)
- Bootstrap 5 (estilização)
- JavaScript
- jQuery 4.x
- CSS3
- Vite (compilação de recursos)
- Interface obrigatoriamente em português brasileiro

Ver [../../specs/04-arquitetura.md](../../specs/04-arquitetura.md) e [../../specs/06-interface-e-identidade-visual.md](../../specs/06-interface-e-identidade-visual.md).

Não introduzir novas bibliotecas ou tecnologias de interface sem justificativa e aprovação.

## 2. Divergência atual do projeto

O repositório contém apenas o esqueleto Laravel com **Tailwind CSS 4** configurado (`package.json`, `resources/css/app.css`, `vite.config.js`) e a página padrão do Laravel em `resources/views/welcome.blade.php`. Bootstrap 5 e jQuery 4.x não estão instalados.

A divergência está registrada (DIV-01, DIV-02 e DIV-10 em [../../specs/04-arquitetura.md](../../specs/04-arquitetura.md)) e **pendente de decisão**. Até que seja resolvida:

- não ampliar o uso de Tailwind em novas telas sem decisão registrada;
- não presumir que o esqueleto atual representa a identidade visual do StudySpace;
- não instalar dependências para corrigir a divergência sem aprovação.

## 3. Identidade visual

Aplicar os tokens definidos em [../../specs/06-interface-e-identidade-visual.md](../../specs/06-interface-e-identidade-visual.md):

- Tema escuro (`:root[data-theme="dark"]`): `--bg: #080B18`, `--surface: #12182A`, `--text: #F4F6FF`, `--primary: #16A5FF`, `--secondary: #8B3DFF`.
- Tema claro (`:root[data-theme="light"]`): `--bg: #F5F7FC`, `--surface: #FFFFFF`, `--text: #111827`, `--primary: #1677FF`, `--secondary: #7028D9`.
- Gradiente da marca: `linear-gradient(120deg, #16A5FF 0%, #4265FF 50%, #8B3DFF 100%)`.

Convenções:

- Utilizar as variáveis CSS (`--bg`, `--surface`, `--text`, `--primary`, `--secondary`) em vez de repetir valores hexadecimais.
- O tema é selecionado pelo atributo `data-theme` (`dark` ou `light`) em `:root`.
- Esses tokens ainda não estão aplicados em `resources/css/app.css` (pendente da reconciliação DIV-01).

Princípios:

- Suportar temas claro e escuro.
- Garantir responsividade e acessibilidade.
- Manter consistência visual.
- Evitar excesso de gradientes e elementos decorativos.
- Não utilizar emojis na interface.
- Não alterar a identidade visual sem necessidade.

Tipografia, tema padrão, catálogo de componentes, ícones e logo estão **pendentes de definição**.

## 4. Estrutura e padrões

- Utilizar Laravel Blade com layouts e componentes reutilizáveis.
- Evitar duplicação de marcação e estilos.
- Compilar recursos exclusivamente via Vite, a partir de `resources/css` e `resources/js`.
- Manter CSS em folhas de estilo organizadas; evitar estilos inline desnecessários.
- JavaScript progressivo e organizado, sem lógica de negócio duplicada do backend.
- Não commitar `public/build`, `node_modules` ou artefatos gerados.
- Respeitar `.npmrc` (`ignore-scripts=true`).

## 5. Internacionalização e formatos

- Textos da interface em português brasileiro.
- Datas: DD/MM/AAAA.
- Horários: formato 24 horas.
- Moeda: Real brasileiro (R$).
- Localidade `pt_BR`, fuso `America/Sao_Paulo`.

## 6. Segurança na interface

- Escapar saída em Blade com a sintaxe padrão (`{{ ... }}`).
- Incluir token CSRF em requisições que alteram estado.
- Não expor dados sensíveis, credenciais ou chaves no HTML/JS.
- Validar entradas também no servidor; validação no cliente é complementar.
- Evitar inserção de HTML não sanitizado.

## 7. Acessibilidade

- Garantir contraste adequado nos dois temas.
- Utilizar marcação semântica e atributos acessíveis.
- Garantir navegação por teclado e foco visível.
- Metas formais de conformidade estão **pendentes de definição**.
