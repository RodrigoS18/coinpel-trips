const dialog = document.querySelector('[data-side-panel]');
const standalone = document.querySelector('main [data-panel-body]');

if (standalone) {
    // Acesso direto ou retorno da validação: o Laravel já entregou a página completa.
    standalone.querySelector('[aria-invalid="true"]')?.focus();
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !event.defaultPrevented && !document.querySelector('dialog[open], [data-row-actions][open]')) {
            standalone.querySelector('[data-panel-close]')?.click();
        }
    });
} else if (dialog?.showModal && window.fetch && window.AbortController) {
    enablePanel(dialog);
}

function enablePanel(panel) {
    const container = panel.querySelector('[data-panel-content]');
    const status = document.querySelector('[data-panel-status]');
    const originalTitle = document.title;
    let pending;
    let returnFocus;
    let closing = false;

    function cancelRequest() {
        pending?.abort();
        pending = null;
        status.textContent = '';
    }

    function restorePage() {
        cancelRequest();
        closing = false;
        panel.close();
        container.replaceChildren();
        document.title = originalTitle;
        returnFocus?.focus({ preventScroll: true });
    }

    function requestClose() {
        cancelRequest();
        // Só voltamos no histórico se esta abertura criou uma entrada de painel.
        if (history.state?.sidePanel && !closing) {
            closing = true;
            history.back();
        }
    }

    async function openPanel(url, fromHistory = false) {
        cancelRequest();
        const request = new AbortController();
        pending = request;
        status.textContent = 'Carregando…';

        try {
            const response = await fetch(url, {
                signal: request.signal,
                headers: { Accept: 'text/html' },
            });

            if (!response.ok || response.redirected || !response.headers.get('content-type')?.includes('text/html')) {
                throw new Error('Resposta inesperada ao carregar o formulário.');
            }

            const html = await response.text();
            // Uma resposta antiga não pode substituir a escolha mais recente.
            if (request.signal.aborted) return;

            const page = new DOMParser().parseFromString(html, 'text/html');
            const body = page.querySelector('[data-panel-body]');
            if (!body) throw new Error('Conteúdo do painel ausente na página.');

            // Uma edição iniciada nos detalhes tem sua própria entrada no histórico.
            // Guarde o controle de origem antes de substituir o conteúdo do diálogo.
            const nested = panel.open;
            if (nested && !fromHistory) {
                history.replaceState({ sidePanel: true, focusId: document.activeElement.id, scroll: panel.scrollTop }, '');
            }
            container.replaceChildren(body);
            body.dispatchEvent(new CustomEvent('panel:loaded', { bubbles: true }));
            if (!nested) panel.showModal();
            panel.scrollTop = 0;
            document.title = page.title || originalTitle;

            // A URL do formulário passa a ser a referência para o envio tradicional.
            // Se outro clique substituiu um Avançar ainda pendente, reutilizamos a entrada.
            if (!fromHistory) {
                if (history.state?.sidePanel && !nested) {
                    history.replaceState({ sidePanel: true }, '', url);
                } else {
                    history.pushState({ sidePanel: true }, '', url);
                }
            }

            // Os atalhos de edição usam fragmentos que funcionam também sem JS.
            const target = history.state?.focusId || location.hash.slice(1);
            const focus = body.querySelector('[aria-invalid="true"]')
                || panel.querySelector('#' + CSS.escape(target || 'panel-title'))
                || body.querySelector('#panel-title');
            focus?.focus();
            if (fromHistory && history.state?.scroll != null) panel.scrollTop = history.state.scroll;
        } catch (error) {
            // Um cancelamento intencional nunca deve navegar para a URL antiga.
            if (request.signal.aborted || error.name === 'AbortError') return;

            if (fromHistory) {
                location.reload();
            } else {
                location.assign(url);
            }
        } finally {
            if (pending === request) {
                pending = null;
                status.textContent = '';
            }
        }
    }

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 ||
            event.ctrlKey || event.metaKey || event.shiftKey || event.altKey ||
            link.target || link.hasAttribute('download')) return;

        if (panel.contains(link) && link.hasAttribute('data-panel-close')) {
            event.preventDefault();
            requestClose();
            return;
        }

        if (!link.hasAttribute('data-panel-open') || link.origin !== location.origin) {
            cancelRequest();
            return;
        }

        event.preventDefault();
        const menu = link.closest('[data-row-actions]');
        // Editar fica oculto ao fechar o menu. O foco deve voltar aos três pontos.
        const trigger = menu?.querySelector('summary') || link;
        if (!panel.open) returnFocus = trigger;
        if (menu) menu.open = false;
        trigger.focus({ preventScroll: true });
        openPanel(link.href);
    });

    panel.addEventListener('cancel', (event) => {
        event.preventDefault();
        requestClose();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && pending) requestClose();
    });

    window.addEventListener('popstate', (event) => {
        if (event.state?.sidePanel) {
            closing = false;
            openPanel(location.href, true);
        } else if (panel.open || pending || closing) {
            restorePage();
        }
    });

    window.addEventListener('pagehide', cancelRequest);
}
