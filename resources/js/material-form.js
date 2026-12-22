import $ from 'jquery';

/**
 * Formulário de material: mostra só o campo do tipo escolhido e avisa, antes do
 * envio, quando o arquivo passa do limite. O servidor valida as mesmas regras.
 */
export function initMaterialForm() {
    const $type = $('[data-material-type]');

    function toggleFields() {
        $('[data-material-field]').each(function () {
            const applies = $(this).data('material-field') === $type.val();

            $(this).prop('hidden', !applies).find(':input').prop('disabled', !applies);
        });
    }

    if ($type.length) {
        $type.on('change', toggleFields);
        toggleFields();
    }

    $('input[type="file"][data-max-bytes]').on('change', function () {
        const file = this.files[0];
        const tooLarge = file && file.size > Number($(this).data('max-bytes'));

        this.setCustomValidity(tooLarge ? $(this).data('max-message') : '');
        this.reportValidity();
    });
}
