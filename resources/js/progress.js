import $ from 'jquery';

/**
 * Marcação de disciplinas sem recarregar a página. O servidor devolve o painel
 * pronto, e aqui só se trocam o bloco da disciplina e o resumo.
 */
export function initProgress() {
    const $error = $('[data-progress-error]');

    if (!$error.length) {
        return;
    }

    // Um envio por vez: uma resposta antiga nunca substitui uma mais nova.
    let queue = Promise.resolve();

    $(document).on('submit', 'form[data-progress-form]', function (event) {
        event.preventDefault();

        const button = event.originalEvent.submitter;
        const body = new FormData(this);

        body.set(button.name, button.value);
        queue = queue.then(() => save(this.action, body, $(this).closest('.grade-block').attr('id'))).then(
            () => $error.prop('hidden', true),
            () => $error.prop('hidden', false),
        );
    });
}

async function save(url, body, blockId) {
    const response = await fetch(url, { method: 'POST', body });
    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
    const newBlock = page.getElementById(blockId);
    const newSummary = page.getElementById('progresso');

    // Sessão encerrada ou disciplina inativada: a resposta não traz a grade.
    if (!response.ok || !newBlock || !newSummary) {
        throw new Error(`Marcação não salva (HTTP ${response.status})`);
    }

    const block = document.getElementById(blockId);
    const focusedMark = block.contains(document.activeElement) ? document.activeElement.dataset.mark : null;
    const top = block.getBoundingClientRect().top;

    document.getElementById('progresso').replaceWith(newSummary);
    block.replaceWith(newBlock);

    if (focusedMark) {
        newBlock.querySelector(`[data-mark="${focusedMark}"]`).focus({ preventScroll: true });
    }

    // A lista acima da grade pode crescer ou encolher. O bloco fica onde estava.
    window.scrollBy({ top: newBlock.getBoundingClientRect().top - top, behavior: 'instant' });

    $('[data-progress-status]').text($(page).find('main [role="status"]').first().text());
}
