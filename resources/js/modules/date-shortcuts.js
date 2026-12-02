document.querySelectorAll('[data-add-years]').forEach((button) => {
    button.addEventListener('click', () => {
        const target = document.getElementById(button.dataset.target);
        const base = document.getElementById(button.dataset.from)?.value || new Date().toISOString().slice(0, 10);
        const date = new Date(base);
        date.setFullYear(date.getFullYear() + Number(button.dataset.addYears));
        target.value = date.toISOString().slice(0, 10);
        target.dispatchEvent(new Event('change', { bubbles: true }));
    });
});

document.querySelectorAll('[data-toggle-by]').forEach((section) => {
    const inputs = document.querySelectorAll(`[name="${section.dataset.toggleBy}"]`);
    const values = section.dataset.toggleValues.split(',');
    const sync = () => {
        const checked = [...inputs].find((i) => i.checked)?.value;
        section.toggleAttribute('hidden', !values.includes(checked));
    };
    inputs.forEach((i) => i.addEventListener('change', sync));
    sync();
});
