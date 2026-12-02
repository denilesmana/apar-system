const MAX_SIDE = 1600;
const QUALITY = 0.8;

async function compress(file) {
    if (!file.type.startsWith('image/')) return file;

    const bitmap = await createImageBitmap(file);
    const scale = Math.min(1, MAX_SIDE / Math.max(bitmap.width, bitmap.height));
    const canvas = Object.assign(document.createElement('canvas'), {
        width: Math.round(bitmap.width * scale),
        height: Math.round(bitmap.height * scale),
    });
    canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);

    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', QUALITY));
    return blob && blob.size < file.size
        ? new File([blob], file.name.replace(/\.\w+$/, '.jpg'), { type: 'image/jpeg' })
        : file;
}

document.querySelectorAll('[data-photo-input]').forEach((wrapper) => {
    const input = wrapper.querySelector('input[type="file"]');
    const preview = wrapper.querySelector('[data-photo-preview]');
    const max = Number(input.dataset.max || 4);
    let files = [];

    const render = () => {
        const transfer = new DataTransfer();
        files.forEach((f) => transfer.items.add(f));
        input.files = transfer.files;

        preview.innerHTML = '';
        files.forEach((file, index) => {
            const item = document.createElement('div');
            item.className = 'relative aspect-square overflow-hidden rounded-xl bg-slate-100 ring-1 ring-slate-200';
            item.innerHTML = `<img src="${URL.createObjectURL(file)}" class="size-full object-cover" alt="">
                <button type="button" class="absolute right-1.5 top-1.5 grid size-7 place-items-center rounded-full bg-slate-900/70 text-white" aria-label="Hapus foto">&times;</button>`;
            item.querySelector('button').addEventListener('click', () => {
                files.splice(index, 1);
                render();
            });
            preview.append(item);
        });
        wrapper.querySelector('[data-photo-add]')?.toggleAttribute('hidden', files.length >= max);
    };

    input.addEventListener('change', async () => {
        const picked = [...input.files].slice(0, max - files.length);
        files = files.concat(await Promise.all(picked.map(compress))).slice(0, max);
        render();
    });
});
