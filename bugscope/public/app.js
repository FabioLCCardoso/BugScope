document.addEventListener('keydown', event => {
    if (event.key === '/' && !event.ctrlKey && !event.metaKey && !event.target.matches('input, textarea, select, [contenteditable]')) {
        const field = document.querySelector('#quick-search');
        if (field) {
            event.preventDefault();
            field.focus();
        }
    }
});
document.addEventListener('submit', event => {
    const prompt = event.target.dataset.confirm;
    if (prompt && !window.confirm(prompt)) event.preventDefault();
});

// Somente o servidor pode autorizar a atribuição. Aqui ocultamos opções inválidas.
const projectSelector = document.querySelector('#project_id');
if (projectSelector) {
    const people = document.querySelector('#assignee_id');
    const groups = [...people.querySelectorAll('optgroup')];
    function refreshPeople() {
        const current = groups.find(group => group.dataset.project === projectSelector.value);
        const initial = current?.querySelector('[selected]')?.value;
        groups.forEach(group => group.remove());
        if (current) people.append(current);
        people.value = initial || '';
    }
    projectSelector.addEventListener('change', refreshPeople);
    refreshPeople();
}

const filters = document.querySelector('#filters');
if (filters) {
    const region = document.querySelector('#results');
    let pending;
    let timer;

    function filterUrl() {
        const url = new URL(filters.action);
        for (const [key, value] of new FormData(filters)) {
            if (value.trim()) url.searchParams.set(key, value.trim());
        }
        return url;
    }

    async function search(url, mode) {
        clearTimeout(timer);
        pending?.abort();
        const controller = new AbortController();
        pending = controller;
        region.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(url, {signal: controller.signal});
            if (!response.ok || response.redirected) throw new Error('Navegação necessária');
            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            const next = doc.querySelector('#results');
            if (!next) throw new Error('A sessão expirou');
            if (controller.signal.aborted) return;
            region.replaceChildren(...next.childNodes);
            if (mode === 'push') history.pushState({}, '', url);
            if (mode === 'replace') history.replaceState({}, '', url);
        } catch (error) {
            if (error.name !== 'AbortError') location.assign(url);
        } finally {
            if (controller === pending) region.removeAttribute('aria-busy');
        }
    }

    filters.addEventListener('submit', event => {
        event.preventDefault();
        search(filterUrl(), 'push');
    });
    filters.querySelectorAll('select').forEach(select => {
        select.addEventListener('change', () => search(filterUrl(), 'push'));
    });
    filters.querySelector('#q').addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => search(filterUrl(), 'replace'), 350);
    });
    region.addEventListener('click', event => {
        const link = event.target.closest('.pagination a');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        search(link.href, 'push');
        region.scrollIntoView({block: 'start'});
    });
    window.addEventListener('popstate', () => {
        const params = new URLSearchParams(location.search);
        for (const field of filters.elements) {
            if (field.name) field.value = params.get(field.name) || '';
        }
        search(location.href, 'none');
    });
}
