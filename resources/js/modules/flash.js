document.querySelectorAll('[data-flash]').forEach((toast) => {
    const dismiss = () => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 300);
    };

    toast.querySelector('[data-flash-close]')?.addEventListener('click', dismiss);
    setTimeout(dismiss, 5000);
});
