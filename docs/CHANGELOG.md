# Changelog

Format: tanggal (WIB), perubahan, dan file yang terlibat.

## [Unreleased] — 2026-12-04

### Ditambahkan
- **Lampu Emergency & Exit Sign**: data lampu (kode `EL-xxx` / `EXIT-xxx`, lokasi, merek, status aktif), pengecekan dengan checklist khusus per jenis lampu, dan status kondisi terakhir. Lampu tidak memakai QR: pengecekan dibuka dari tombol **Cek** di daftar lampu.
  - `app/Models/EmergencyLight.php`, `app/Enums/LightType.php`, `app/Http/Controllers/EmergencyLight*.php`, `app/Http/Requests/EmergencyLightRequest.php`, `resources/views/lights/*`, `resources/views/components/light/*`, `resources/js/modules/light-form.js`
- **Denah layout APAR & Hydrant**: unggah, lihat, ganti, dan hapus gambar denah per gedung/lantai.
  - `app/Models/FloorLayout.php`, `app/Http/Controllers/FloorLayoutController.php`, `app/Http/Requests/FloorLayoutRequest.php`, `resources/views/floor-layouts/*`, `resources/js/modules/image-preview.js`
- **Checklist per jenis alat**: kolom `category` (apar / emergency / exit_sign). Checklist lama otomatis menjadi `apar`. Seeder menambahkan checklist default untuk lampu.
  - `app/Enums/ChecklistCategory.php`, `app/Http/Controllers/ChecklistItemController.php`, `resources/views/checklist/*`, `database/seeders/*`
- **Seeder per fitur**: `LightChecklistSeeder` (checklist lampu, ikut `MasterDataSeeder` sehingga jalan juga di production), `EmergencyLightSeeder` (demo lampu + riwayat cek), dan `FloorLayoutSeeder` (demo denah SVG yang digambar dari data lokasi/APAR/Hydrant/lampu, tanpa butuh ekstensi GD). Dua seeder demo dipanggil dari `DemoSeeder`.
  - `database/seeders/LightChecklistSeeder.php`, `database/seeders/EmergencyLightSeeder.php`, `database/seeders/FloorLayoutSeeder.php`
- **Migrasi**: `database/migrations/2026_12_04_000100..000400_*`. Migrasi `000400` menghapus kolom `qr_token` di database yang sempat menjalankan versi awal tabel lampu, dan tidak berbuat apa-apa di database baru. (tabel `emergency_lights`, `floor_layouts`, kolom `inspections.emergency_light_id`, `checklist_items.category`, dan constraint Postgres "tepat satu alat per inspeksi").
- **Test**: `tests/Feature/EmergencyLightTest.php`, `FloorLayoutTest.php`, `RoleAccessTest.php`, `ExtinguisherInspectionTest.php`.

### Diubah
- Tabel `inspections` dipakai bersama APAR dan lampu (`extinguisher_id` kini nullable). Riwayat Inspeksi, export CSV, dan dashboard menampilkan jenis alat.
- Form inspeksi dipecah menjadi partial `resources/views/inspections/_form.blade.php`.
- Validasi inspeksi hanya menerima poin checklist milik jenis alat yang dicek.
- Dashboard menampilkan ringkasan lampu. Sidebar mendapat menu **Lampu Darurat** dan **Denah Layout**.
- Deskripsi role diperbarui sesuai hak akses baru.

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
