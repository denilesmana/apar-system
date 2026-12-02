const search = document.querySelector('[data-global-search]');

document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k' && search) {
        e.preventDefault();
        search.focus();
    }
});
