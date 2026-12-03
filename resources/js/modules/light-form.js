// Saat menambah lampu: ganti saran kode (EL-xxx / EXIT-xxx) mengikuti jenis yang dipilih,
// selama kode belum diubah manual oleh admin.
const form = document.querySelector('[data-light-form]');

if (form) {
    const suggestions = JSON.parse(form.dataset.codeSuggestions || '{}');
    const code = form.querySelector('[data-code-input]');
    const suggested = new Set(Object.values(suggestions));

    form.addEventListener('change', (e) => {
        if (e.target.name !== 'type' || !code) return;
        if (code.value === '' || suggested.has(code.value)) {
            code.value = suggestions[e.target.value] ?? code.value;
        }
    });
}
