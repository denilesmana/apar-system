const sidebar = document.querySelector('[data-sidebar]');
const backdrop = document.querySelector('[data-sidebar-backdrop]');

function setOpen(open) {
    if (!sidebar) return;
    sidebar.dataset.open = open;
    backdrop?.toggleAttribute('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open);
}

document.querySelectorAll('[data-sidebar-toggle]').forEach((button) =>
    button.addEventListener('click', () => setOpen(sidebar.dataset.open !== 'true')),
);

backdrop?.addEventListener('click', () => setOpen(false));
document.addEventListener('keydown', (e) => e.key === 'Escape' && setOpen(false));
