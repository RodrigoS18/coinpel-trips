const currency = new Intl.NumberFormat('pt-BR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

// Aceita o decimal do Laravel e a escrita brasileira, inclusive em colagens.
// Só removemos os pontos quando a vírgula deixa claros os grupos de milhares.
function decimalValue(value) {
    const amount = value.trim().replace(/^R\$\s*/i, '');

    if (/^\d{1,3}(\.\d{3})+,\d{1,2}$/.test(amount)) {
        return amount.replaceAll('.', '').replace(',', '.');
    }

    if (/^\d+([,.]\d{1,2})?$/.test(amount)) {
        return amount.replace(',', '.');
    }

    return null;
}

function enablePrice(form) {
    const price = form.elements.ticket_price;
    const maximum = Number(price.max);

    // Sem JS, o campo numérico já envia o decimal aceito pelo Form Request.
    price.type = 'text';
    price.placeholder = '0,00';

    function validate() {
        const amount = decimalValue(price.value);
        const invalid = amount === null || Number(amount) > maximum;
        price.setCustomValidity(price.value && invalid
            ? 'Informe um valor entre R$ 0,00 e R$ ' + currency.format(maximum) + ', com até duas casas decimais.'
            : '');
    }

    function format() {
        validate();
        if (price.validity.valid) {
            price.value = currency.format(Number(decimalValue(price.value)));
        }
    }

    price.addEventListener('input', validate);
    price.addEventListener('blur', format);
    format();

    // A representação enviada muda sem alterar o campo visível nem interceptar o POST.
    form.addEventListener('formdata', (event) => {
        const amount = decimalValue(price.value);
        if (amount !== null) event.formData.set(price.name, amount);
    });
}

function initTripForms(container) {
    // Na lista e no painel, o diálogo substitui a confirmação manual sem mudar o envio.
    for (const cancelForm of container.querySelectorAll('[data-trip-cancel]')) {
        cancelForm.addEventListener('submit', (event) => {
            if (!window.confirm('Cancelar esta viagem? Ela permanecerá no histórico como cancelada e não poderá mais ser editada.')) {
                event.preventDefault();
            }
        });
        cancelForm.querySelector('label').remove();
    }

    const form = container.querySelector('[data-trip-form]');
    if (!form) return;

    for (const select of form.querySelectorAll('select')) {
        const info = form.querySelector('#' + select.id + '-info');

        function showSelection() {
            // Somente texto escapado pelo Blade, sem montar HTML com dados do cadastro.
            info.textContent = select.selectedOptions[0]?.dataset.info ?? '';
        }

        select.addEventListener('change', showSelection);
        showSelection();
    }

    enablePrice(form);
}

// Acesso direto e retorno com erros usam a página inteira. O painel insere um novo formulário.
initTripForms(document);
document.addEventListener('panel:loaded', (event) => initTripForms(event.target));
