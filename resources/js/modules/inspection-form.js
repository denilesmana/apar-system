const form = document.querySelector('[data-inspection-form]');

if (form) {
    const conditionHint = form.querySelector('[data-condition-hint]');
    const progress = form.querySelector('[data-checklist-progress]');
    const groups = [...form.querySelectorAll('[data-check-group]')];

    const update = () => {
        const answered = groups.filter((g) => g.querySelector('input:checked'));
        const problems = groups.filter((g) => g.querySelector('input[value="tidak_ok"]:checked'));
        const condition = form.querySelector('input[name="condition"]:checked')?.value;

        if (progress) progress.textContent = `${answered.length}/${groups.length}`;
        conditionHint?.toggleAttribute('hidden', !(problems.length && condition === 'baik'));

        groups.forEach((g) => {
            const bad = g.querySelector('input[value="tidak_ok"]:checked');
            g.querySelector('[data-check-note]')?.toggleAttribute('hidden', !bad);
        });
    };

    form.querySelector('[data-mark-all-ok]')?.addEventListener('click', () => {
        groups.forEach((g) => {
            const ok = g.querySelector('input[value="ok"]');
            if (ok && !g.querySelector('input:checked')) ok.checked = true;
        });
        update();
    });

    form.addEventListener('change', update);
    update();

    if ('geolocation' in navigator) {
        navigator.geolocation.getCurrentPosition(
            ({ coords }) => {
                form.querySelector('[name="latitude"]').value = coords.latitude.toFixed(6);
                form.querySelector('[name="longitude"]').value = coords.longitude.toFixed(6);
            },
            () => {},
            { enableHighAccuracy: true, timeout: 8000 },
        );
    }

    form.addEventListener('submit', () => {
        const button = form.querySelector('[type="submit"]');
        button?.setAttribute('disabled', '');
        button?.classList.add('opacity-70');
    });
}
