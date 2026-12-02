# Changelog

Format: tanggal (WIB), perubahan, dan file yang terlibat.

## [1.0.0] — 2026-12-02

Rilis awal sistem pengecekan APAR berbasis QR.

### Ditambahkan
- **Project dasar**: Laravel 13 (skeleton v13.11.0), PostgreSQL sebagai database default, Tailwind CSS 4 + Vite, font Plus Jakarta Sans (self-hosted), dan zona waktu `Asia/Jakarta`.
  - `composer.json`, `package.json`, `vite.config.js`, `.env.example`, `config/app.php`
- **Database**: tabel `users` (username + role), `locations`, `extinguisher_types`, `checklist_items`, `extinguishers`, `inspections`, `inspection_results`, `inspection_photos`, `maintenances`.
  - `database/migrations/0001_01_01_000000_create_users_table.php` (diubah dari bawaan Laravel)
  - `database/migrations/2026_12_02_000100_create_master_tables.php`
  - `database/migrations/2026_12_02_000200_create_extinguishers_table.php`
  - `database/migrations/2026_12_02_000300_create_inspection_tables.php`
- **Model & enum**: `app/Models/*`, `app/Enums/*`
- **Logika bisnis**: penyimpanan inspeksi dan perawatan dalam satu transaksi, serta generate QR SVG.
  - `app/Services/InspectionRecorder.php`, `app/Services/MaintenanceRecorder.php`, `app/Services/QrCode.php`
- **Autentikasi & role**: login dengan username, middleware role (admin/petugas/viewer), dan logout otomatis untuk akun yang dinonaktifkan.
  - `app/Http/Controllers/Auth/LoginController.php`, `app/Http/Middleware/*`, `bootstrap/app.php`, `app/Providers/AppServiceProvider.php`
- **Halaman & controller**: dashboard, scan QR (kamera + manual), halaman publik `/a/{token}`, CRUD APAR, inspeksi, perawatan, cetak QR, export CSV, master data (lokasi, jenis, checklist, pengguna), dan profil.
  - `app/Http/Controllers/*`, `app/Http/Requests/*`, `routes/web.php`, `resources/views/**`
- **Komponen UI responsif**: layout dengan sidebar/drawer + bottom nav, `responsive-list` (tabel ↔ kartu), button, card, badge, stat-card, dan komponen form.
  - `resources/views/components/**`, `app/View/Components/Icon.php`, `resources/icons/*`
- **JavaScript**: modul kecil untuk sidebar, notifikasi, konfirmasi hapus, pilih banyak + cetak QR, shortcut Ctrl+K, form inspeksi, kompres foto, tombol tanggal (+1 tahun), dan scanner QR.
  - `resources/js/app.js`, `resources/js/modules/*`
- **Pengingat kadaluarsa**: command `apar:reminder` + jadwal harian 07:00.
  - `app/Console/Commands/SendExpiryReminder.php`, `app/Notifications/ExpiryReminder.php`, `routes/console.php`
- **Bahasa Indonesia** untuk pesan validasi & autentikasi: `lang/id/*`
- **Logo & tema**: logo transparan, versi mark & putih, favicon, dan palet warna `brand-*` dari biru logo.
  - `public/images/*`, `public/favicon.png`, `public/favicon.ico`, `resources/css/app.css`
- **Halaman error** 403/404/419/500: `resources/views/errors/*`
- **Seeder**: data master (admin, jenis APAR, checklist) + data demo untuk non-production.
  - `database/seeders/*`

### Dihapus
- File bawaan skeleton yang tidak dipakai: `resources/views/welcome.blade.php`, `database/factories/UserFactory.php`, `CHANGELOG.md` (milik Laravel), `AGENTS.md`, `CLAUDE.md`.
