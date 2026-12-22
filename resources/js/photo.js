import $ from 'jquery';

// Lado da foto enviada, em pixels. O maior quadro da interface tem 112.
const SIDE = 512;

/**
 * Recorta a foto no centro e a reduz antes do envio, para que fotos de celular
 * caibam no limite do servidor. O servidor confere o arquivo de novo.
 */
async function shrink(file) {
    const image = await createImageBitmap(file, { imageOrientation: 'from-image' });
    const crop = Math.min(image.width, image.height);
    const side = Math.min(SIDE, crop);
    const canvas = document.createElement('canvas');
    canvas.width = side;
    canvas.height = side;

    const context = canvas.getContext('2d');
    // JPEG não tem transparência. Sem isto, o fundo de um PNG sairia preto.
    context.fillStyle = '#ffffff';
    context.fillRect(0, 0, side, side);
    context.imageSmoothingQuality = 'high';
    context.drawImage(image, (image.width - crop) / 2, (image.height - crop) / 2, crop, crop, 0, 0, side, side);
    image.close();

    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.88));

    return new File([blob], file.name.replace(/\.[^.]*$/, '') + '.jpg', { type: 'image/jpeg' });
}

export function initPhotoField() {
    const $input = $('[data-photo-input]');

    if (!$input.length) {
        return;
    }

    const input = $input[0];
    const $preview = $('[data-photo-preview]');
    const $error = $('#photo-erro');
    const $submit = $input.closest('form').find('button[type="submit"]');
    const savedPreview = $preview.html();
    let previewUrl = null;
    let selection = 0;

    function showPreview(file) {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = file ? URL.createObjectURL(file) : null;

        if (previewUrl) {
            $preview.empty().append($('<img>', { src: previewUrl, alt: '' }));
        } else {
            $preview.html(savedPreview);
        }
    }

    function showError(message) {
        $error.text(message);
        $input.toggleClass('is-invalid', message !== '').attr('aria-invalid', message ? 'true' : null);
    }

    function reject(message) {
        input.value = '';
        showPreview(null);
        showError(message);
    }

    $input.on('change', async function () {
        const file = input.files[0];
        const current = ++selection;

        showError('');

        if (!file) {
            showPreview(null);

            return;
        }

        if (!input.accept.split(',').includes(file.type)) {
            reject('Escolha uma imagem JPG, PNG ou WebP.');

            return;
        }

        $submit.prop('disabled', true);

        try {
            const photo = await shrink(file);

            // A pessoa pode ter escolhido outra foto enquanto esta era preparada.
            if (current !== selection) {
                return;
            }

            const transfer = new DataTransfer();
            transfer.items.add(photo);
            input.files = transfer.files;
            showPreview(photo);
        } catch {
            if (current === selection) {
                reject('Não foi possível ler esta imagem. Escolha outra foto.');
            }
        } finally {
            if (current === selection) {
                $submit.prop('disabled', false);
            }
        }
    });
}
