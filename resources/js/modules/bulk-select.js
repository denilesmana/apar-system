const root = document.querySelector('[data-bulk]');

if (root) {
    const all = root.querySelector('[data-bulk-all]');
    const items = () => [...root.querySelectorAll('[data-bulk-item]')];
    const action = document.querySelector('[data-bulk-action]');
    const counter = document.querySelector('[data-bulk-count]');

    const refresh = () => {
        const checked = items().filter((i) => i.checked);
        if (counter) counter.textContent = checked.length ? `(${checked.length})` : '';
        if (action) {
            const url = new URL(action.dataset.baseUrl, window.location.origin);
            checked.forEach((i) => url.searchParams.append('ids[]', i.value));
            action.href = url.toString();
        }
        if (all) all.checked = checked.length > 0 && checked.length === items().length;
    };

    all?.addEventListener('change', () => {
        items().forEach((i) => (i.checked = all.checked));
        refresh();
    });
    root.addEventListener('change', (e) => e.target.matches('[data-bulk-item]') && refresh());
    refresh();
}
