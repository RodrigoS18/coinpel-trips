function normalizeName(value) {
    // Separa os acentos das letras para comparar sem alterar o nome exibido.
    return value.trim().toLowerCase().normalize('NFD').replace(/\p{M}/gu, '');
}

const search = document.querySelector('[data-list-search]');

if (search) {
    const status = document.querySelector('[data-search-status]');
    const filters = document.querySelector('[data-list-filters]');
    const select = filters.querySelector('[data-list-filter]');
    const clear = filters.querySelector('[data-clear-filters]');
    const items = Array.from(document.querySelectorAll('[data-search-name]'), element => ({
        element,
        name: normalizeName(element.dataset.searchName),
        category: element.dataset.searchCategory,
    }));

    function filterList() {
        const query = normalizeName(search.value);
        let count = 0;

        for (const { element, name, category } of items) {
            element.hidden = !name.includes(query) || (select.value !== '' && category !== select.value);
            if (element.hidden) {
                const menu = element.querySelector('[data-row-actions][open]');
                if (menu) menu.open = false;
            }
            if (!element.hidden) count++;
        }

        status.classList.toggle('sr-only', count > 0);
        status.textContent = count === 0
            ? 'Nenhum resultado encontrado com a pesquisa e o filtro atuais.'
            : `Registros exibidos: ${count}.`;
    }

    // Sem registros, o Blade já apresenta a mensagem de listagem vazia.
    if (items.length) {
        const categories = [...new Set(items.map(item => item.category).filter(Boolean))];
        categories.sort((first, second) => first.localeCompare(second, 'pt-BR'));
        for (const category of categories) select.add(new Option(category, category));

        filters.hidden = false;
        search.disabled = false;
        search.addEventListener('input', filterList);
        select.addEventListener('change', filterList);
        clear.addEventListener('click', () => {
            search.value = '';
            select.value = '';
            filterList();
            filters.open = false;
            search.focus();
        });
        filters.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                event.stopPropagation();
                filters.open = false;
                filters.querySelector('summary').focus();
            }
        });
        document.addEventListener('click', event => {
            if (!filters.contains(event.target)) filters.open = false;
        });
        window.addEventListener('pageshow', filterList);
    }
}
