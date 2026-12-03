// Pratinjau gambar sebelum diunggah (form denah layout).
document.querySelectorAll('[data-image-preview]').forEach((wrapper) => {
    const input = wrapper.querySelector('input[type="file"]');
    const img = wrapper.querySelector('[data-image-preview-img]');
    const label = wrapper.querySelector('[data-image-preview-label]');

    input?.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file || !img) return;
        if (img.src.startsWith('blob:')) URL.revokeObjectURL(img.src);
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        if (label) label.textContent = file.name;
    });
});
