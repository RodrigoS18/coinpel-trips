function setupAccountControls(container) {
    for (const button of container.querySelectorAll('[data-toggle-password]')) {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        const label = input.labels[0].textContent.replace(/:$/, '').toLowerCase();
        button.hidden = false;

        button.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Ocultar' : 'Mostrar';
            button.setAttribute('aria-label', button.textContent + ' ' + label);
        });
    }

    for (const form of container.querySelectorAll('[data-admin-confirm]')) {
        // Sem JS, a caixa obrigatória confirma a ação. Com JS, o diálogo a substitui.
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.adminConfirm)) event.preventDefault();
        });
        form.querySelector('[data-confirm-fallback]').remove();
    }
}

setupAccountControls(document);
// A autenticação usa páginas próprias, fora do controle de foco do painel lateral.
document.querySelector('[data-auth-page] [aria-invalid="true"]')?.focus();
document.addEventListener('panel:loaded', (event) => setupAccountControls(event.target));
