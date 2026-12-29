// Se a imagem privada falhar, a inicial continua disponível no mesmo espaço.
document.addEventListener('error', (event) => {
    if (event.target.matches?.('[data-driver-photo]')) event.target.hidden = true;
}, true);

// O formulário pode vir na página inicial ou em uma nova resposta do painel.
setupDriverForm(document);
document.addEventListener('panel:loaded', (event) => setupDriverForm(event.target));

function setupDriverForm(root) {
    for (const photo of root.querySelectorAll('[data-driver-photo]')) {
        if (photo.complete && !photo.naturalWidth) photo.hidden = true;
    }

    const userPhoto = root.querySelector('[data-user-photo-field]');
    if (userPhoto) setupPreview(userPhoto);

    const form = root.querySelector('[data-driver-form]');
    if (!form) return;

    const license = form.elements.has_driver_license;
    const fields = form.querySelectorAll('[data-license-fields] input');

    function updateLicense() {
        const licensed = license.value === '1';
        // Desabilitar preserva a digitação caso a pessoa volte a selecionar Sim.
        for (const field of fields) {
            field.disabled = !licensed;
            field.required = licensed;
        }
    }

    license.addEventListener('change', updateLicense);
    updateLicense();

    // Sem suporte a formdata, o HTML exige os dígitos diretamente.
    if ('FormDataEvent' in window) {
        maskDigits(form.elements.cpf, '000.000.000-00', 'CPF');
        maskDigits(form.elements.zip_code, '00000-000', 'CEP');

        // O envio continua nativo, inclusive para arquivos e para o método PUT.
        form.addEventListener('formdata', ({ formData }) => {
            for (const name of ['cpf', 'zip_code']) {
                formData.set(name, form.elements[name].value.replace(/\D/g, ''));
            }
        });
    }

    setupPreview(form);
}

function maskDigits(input, mask, label) {
    const limit = mask.replace(/\D/g, '').length;
    const message = `O ${label} deve ter ${limit} dígitos. Remova os dígitos excedentes.`;
    input.pattern = mask.replaceAll('.', '\\.').replaceAll('0', '[0-9]');

    // Preserve a mensagem e o estado de erro que o Laravel possa ter devolvido.
    const serverError = input.getAttribute('aria-describedby');
    const warning = document.createElement('p');
    warning.id = `${input.id}-overflow`;
    warning.className = 'mt-1 text-sm text-red-700 empty:mt-0';
    warning.setAttribute('role', 'alert');
    input.after(warning);
    input.setAttribute('aria-describedby', [serverError, warning.id].filter(Boolean).join(' '));

    function format() {
        const digits = input.value.replace(/\D/g, '');

        // Mantenha a entrada inteira e o cursor no lugar até a pessoa corrigir o excesso.
        if (digits.length > limit) {
            input.setCustomValidity(message);
            input.setAttribute('aria-invalid', 'true');
            if (!warning.textContent) warning.textContent = message;
            return;
        }

        if (warning.textContent) {
            input.setCustomValidity('');
            warning.textContent = '';
            if (!serverError) input.removeAttribute('aria-invalid');
        }

        // Conte os dígitos antes do cursor para permitir correções no meio do texto.
        const before = input.value.slice(0, input.selectionStart).replace(/\D/g, '').length;
        let value = '';
        let index = 0;
        let cursor = 0;

        for (const character of mask) {
            if (index === digits.length) break;
            value += character === '0' ? digits[index++] : character;
            if (character === '0' && index <= before) cursor = value.length;
        }

        input.value = value;
        input.setSelectionRange(cursor, cursor);
    }

    input.addEventListener('input', format);
    format();
}

function setupPreview(container) {
    const input = container.querySelector('input[name="profile_photo"]');
    const maxSizeMB = Number(input.dataset.maxSizeMb);
    const maxSizeBytes = maxSizeMB * 1024 * 1024;
    const preview = container.querySelector('[data-photo-preview]');
    const status = container.querySelector('#photo-status');
    const clear = container.querySelector('[data-clear-photo]');

    // Sem JS, o seletor nativo continua mostrando o nome do arquivo escolhido.
    input.className = 'peer sr-only';
    clear.addEventListener('click', () => {
        input.value = '';
        input.dispatchEvent(new Event('change'));
        input.focus();
    });

    function showError(message) {
        input.setCustomValidity(message);
        status.textContent = message;
        status.classList.add('text-red-700');
    }

    input.addEventListener('change', () => {
        const file = input.files[0];
        clear.hidden = !file;
        input.setCustomValidity('');
        status.classList.remove('text-red-700');
        status.textContent = '';
        preview.hidden = true;
        preview.onload = preview.onerror = null;
        preview.removeAttribute('src');
        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            showError('Escolha uma imagem JPG, PNG ou WebP.');
            return;
        }

        if (file.size > maxSizeBytes) {
            showError(`A imagem deve possuir no máximo ${maxSizeMB} MB.`);
            return;
        }

        // A prévia fica no navegador. Ignore leituras de uma seleção anterior.
        const reader = new FileReader();
        reader.onload = () => {
            if (input.files[0] !== file) return;
            preview.onload = () => {
                preview.hidden = false;
                status.textContent = file.name;
            };
            preview.onerror = () => showError('Não foi possível abrir a imagem. Escolha outra foto.');
            preview.src = reader.result;
        };
        reader.onerror = () => {
            if (input.files[0] === file) showError('Não foi possível ler o arquivo.');
        };
        reader.readAsDataURL(file);
    });
}
