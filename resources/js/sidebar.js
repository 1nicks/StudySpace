import $ from 'jquery';

const STORAGE_KEY = 'studyspace:sidebar';

// Mesma largura em que o CSS deixa de usar o menu lateral do celular.
const desktop = window.matchMedia('(min-width: 992px)');

/**
 * Sidebar do computador: um clique fora recolhe, um clique nela abre.
 * No celular, o offcanvas do Bootstrap cuida de abrir e fechar.
 */
export function initSidebar() {
    const $root = $(document.documentElement);
    const $sidebar = $('.sidebar');
    const $toggle = $('[data-sidebar-toggle]');

    if (!$sidebar.length) {
        return;
    }

    const isCollapsed = () => $root.attr('data-sidebar') === 'collapsed';

    function sync() {
        const iconsOnly = isCollapsed() && desktop.matches;

        $toggle.attr('aria-expanded', String(!isCollapsed()));

        // Recolhida, a dica mostra o nome de cada ícone a quem usa o mouse.
        $sidebar.find('.sidebar-item').each(function () {
            $(this).attr('title', iconsOnly ? $(this).find('.sidebar-label').text().replace(/\s+/g, ' ').trim() : null);
        });
    }

    function setCollapsed(collapsed) {
        if (collapsed === isCollapsed()) {
            return;
        }

        $root.attr('data-sidebar', collapsed ? 'collapsed' : null);
        sync();

        try {
            localStorage.setItem(STORAGE_KEY, collapsed ? 'collapsed' : 'expanded');
        } catch {
            // Sem armazenamento, o estado vale só para esta página.
        }
    }

    $toggle.on('click', () => setCollapsed(!isCollapsed()));

    $(document).on('click', function (event) {
        // Enter e Espaço também geram clique, com detail 0. Pelo teclado, só o botão alterna.
        if (!desktop.matches || event.originalEvent?.detail === 0) {
            return;
        }

        const $target = $(event.target);

        if (!$target.closest('.sidebar').length) {
            setCollapsed(true);
        } else if (!$target.closest('a, button').length) {
            setCollapsed(false);
        }
    });

    $(desktop).on('change', sync);
    sync();
}
