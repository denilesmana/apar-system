const root = document.querySelector('[data-scanner]');

if (root) {
    const video = root.querySelector('video');
    const status = root.querySelector('[data-scanner-status]');
    const startButton = root.querySelector('[data-scanner-start]');
    let scanner;

    const handle = ({ data }) => {
        let url;
        try {
            url = new URL(data);
        } catch {
            status.textContent = 'QR ini bukan QR APAR.';
            return;
        }
        if (url.origin === window.location.origin && url.pathname.startsWith('/a/')) {
            scanner.stop();
            status.textContent = 'QR terbaca, membuka data APAR…';
            window.location.href = url.href;
        } else {
            status.textContent = 'QR ini bukan milik sistem APAR.';
        }
    };

    const start = async () => {
        startButton.setAttribute('hidden', '');
        status.textContent = 'Menyalakan kamera…';
        try {
            const { default: QrScanner } = await import('qr-scanner');
            scanner = new QrScanner(video, handle, {
                preferredCamera: 'environment',
                highlightScanRegion: true,
                highlightCodeOutline: true,
                returnDetailedScanResult: true,
            });
            await scanner.start();
            status.textContent = 'Arahkan kamera ke stiker QR di tabung APAR.';
        } catch (error) {
            startButton.removeAttribute('hidden');
            status.textContent = window.isSecureContext
                ? 'Kamera tidak bisa dibuka. Izinkan akses kamera di browser, atau ketik kode APAR di bawah.'
                : 'Kamera butuh koneksi HTTPS. Untuk sementara, ketik kode APAR di bawah.';
        }
    };

    startButton.addEventListener('click', start);
    start();
}
