# APAR Check

Sistem pengecekan APAR (Alat Pemadam Api Ringan) berbasis QR code dan web. Setiap tabung punya stiker QR; petugas scan pakai HP, mengisi checklist, dan semua riwayat tersimpan di database.

- **Stack:** Laravel 13 · PHP 8.3+ (disarankan PHP 8.5) · PostgreSQL · Tailwind CSS 4 · Vite
- **Satu project:** backend dan frontend (Blade) ada di satu aplikasi Laravel, tanpa SPA terpisah
- **Tanpa UI kit:** tidak memakai Filament, Livewire, Alpine, atau Bootstrap. Semua tampilan memakai komponen Blade + Tailwind, ditambah sedikit JavaScript vanilla.

---

## Fitur

| Fitur | Keterangan |
|---|---|
| Data Hydrant | Admin dapat mencatat dan memperbarui Hydrant, termasuk kode, lokasi, merek, nomor seri, tanggal pemasangan, status, dan catatan. |
| Lampu Emergency & Exit Sign | Admin mendata lampu (kode otomatis `EL-001` / `EXIT-001`). Lampu **tidak memakai QR**: petugas membuka menu **Lampu Darurat**, menekan **Cek** pada lampu yang diperiksa, lalu mengisi checklist khusus lampu. Status terakhir (Baik / Perlu perbaikan / Rusak) tampil di daftar dan dashboard. |
| Denah layout | Admin mengunggah gambar denah penempatan APAR & Hydrant per gedung/lantai (JPG/PNG/WEBP, maks. 10 MB). Semua role bisa melihat dan mengunduh. |
| Scan QR | Kamera HP bawaan bisa langsung scan stiker, atau pakai halaman **Scan QR** di aplikasi (bisa scan berturut-turut). Ada juga input kode manual. |
| Halaman publik APAR | `/a/{token}`: siapa pun yang scan bisa melihat status APAR. Untuk mengisi inspeksi wajib login, dan setelah login petugas langsung diarahkan ke form inspeksi APAR tersebut. |
| Form inspeksi | Dipakai untuk APAR dan lampu. Checklist dinamis per jenis alat (Sesuai / Tidak sesuai / N/A), tombol "Semua sesuai", kesimpulan kondisi, catatan, hingga 4 foto (dikompres di browser), dan titik GPS otomatis. |
| Perawatan & kadaluarsa | Catat refill, servis, ganti unit, atau uji hidrostatik. Tanggal kadaluarsa ikut ter-update, dan tanggal lama tetap tercatat sebagai jejak audit. |
| Dashboard | Statistik, progres inspeksi bulan ini, grafik 6 bulan, daftar APAR yang perlu perhatian, dan inspeksi terbaru. |
| Cetak QR | Lembar stiker siap print (pilih beberapa APAR atau semua). QR bisa dibuat ulang kalau stiker hilang. |
| Laporan | Filter riwayat inspeksi per jenis alat (APAR / Lampu Emergency / Exit Sign), bulan, kondisi, dan kode, lalu export ke CSV (bisa dibuka di Excel). |
| Pengingat | `php artisan apar:reminder` mengirim email ke admin berisi daftar APAR yang kadaluarsa atau akan kadaluarsa dalam 30 hari. Otomatis jalan setiap hari jam 07:00 lewat scheduler. |
| Role | **Admin** (semua akses), **Petugas** (scan + inspeksi APAR & lampu), **Viewer** (hanya lihat). Rinciannya ada di tabel hak akses di bawah. |

### Hak akses per role

| Aksi | Admin | Petugas | Viewer |
|---|:-:|:-:|:-:|
| Lihat dashboard, daftar APAR / Hydrant / lampu, riwayat, denah | ✓ | ✓ | ✓ |
| Scan QR APAR, isi pengecekan APAR & lampu | ✓ | ✓ | – |
| Tambah/ubah APAR, Hydrant, lampu; cetak & buat ulang QR APAR | ✓ | – | – |
| Unggah/ubah/hapus denah layout | ✓ | – | – |
| Master data (lokasi, jenis APAR, checklist per jenis alat, pengguna) | ✓ | – | – |

## Instalasi

Kebutuhan: PHP 8.3+ dengan ekstensi `pdo_pgsql`, Composer, Node.js 20+, dan PostgreSQL 14+.

```bash
# 1. Buat database
sudo -u postgres psql -c "CREATE USER apar WITH PASSWORD 'ganti-password';"
sudo -u postgres psql -c "CREATE DATABASE apar OWNER apar;"

# 2. Install
cp .env.example .env          # lalu isi DB_PASSWORD, APP_URL, dan MAIL_*
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build

# 3. Jalankan (development)
php artisan serve
```

Login awal: **admin / password**. Segera ganti password lewat menu Profil.

Seeder bisa juga dijalankan per fitur (aman dijalankan berulang, data tidak tergandakan):

```bash
php artisan db:seed --class=LightChecklistSeeder   # checklist default lampu, aman untuk production
php artisan db:seed --class=EmergencyLightSeeder   # demo: 6 Lampu Emergency + 4 Exit Sign + riwayat cek
php artisan db:seed --class=FloorLayoutSeeder      # demo: denah SVG per gedung/lantai dari data yang ada
```

`php artisan db:seed` di environment selain `production` juga mengisi **data demo** (24 APAR, riwayat 6 bulan, user `budi`/`sari` sebagai petugas, dan `manajer` sebagai viewer, semuanya dengan password `password`). Di production hanya data master yang diisi: admin, jenis APAR, dan checklist default.

### Catatan production

- **Wajib HTTPS.** Kamera di browser hanya bisa dipakai lewat HTTPS, dan password dikirim dari HP.
- `APP_URL` harus sama dengan domain asli, karena URL di dalam QR dibuat dari situ. Kalau domain berubah, cetak ulang stiker.
- Tambahkan cron untuk scheduler:
  ```
  * * * * * cd /path/ke/project && php artisan schedule:run >> /dev/null 2>&1
  ```
- `APP_COMPANY` di `.env` mengatur nama perusahaan di sidebar, halaman login, dan stiker.

## Struktur project

```
app/
├── Console/Commands/SendExpiryReminder.php   # apar:reminder
├── Enums/                    # Role, Condition, CheckResult, MaintenanceType, ExpiryStatus, LightType, ChecklistCategory
├── Http/
│   ├── Controllers/          # satu controller per menu
│   ├── Middleware/           # cek role & akun aktif
│   └── Requests/             # validasi form
├── Models/                   # Extinguisher (APAR), Inspection, Maintenance, dst.
├── Notifications/ExpiryReminder.php
├── Services/
│   ├── InspectionRecorder.php   # simpan inspeksi + update status APAR (1 transaksi)
│   ├── MaintenanceRecorder.php  # simpan refill + update kadaluarsa (1 transaksi)
│   └── QrCode.php               # generate SVG QR
└── View/Components/Icon.php

resources/
├── css/app.css               # tema Tailwind (warna brand dari logo)
├── icons/                    # ikon SVG (Lucide, lisensi ISC)
├── js/modules/               # JS kecil per fitur (sidebar, scanner, foto, dll.)
└── views/
    ├── components/
    │   ├── layouts/          # app (sidebar + bottom nav), guest
    │   ├── ui/               # button, card, badge, stat-card, responsive-list, ...
    │   ├── form/             # input, select, textarea, toggle, radio-card
    │   ├── nav/              # link sidebar & bottom nav
    │   └── apar/             # badge status & info kadaluarsa
    └── <halaman>/            # dashboard, extinguishers, inspections, scan, ...
```

### Tabel database

| Tabel | Isi |
|---|---|
| `users` | Akun dengan `role` admin / petugas / viewer |
| `locations` | Gedung, lantai, area |
| `hydrants` | Data Hydrant, dengan lokasi bersama APAR |
| `extinguisher_types` | Jenis APAR (Powder, CO2, Foam, …) |
| `extinguishers` | Data APAR + `qr_token` acak + kondisi & tanggal cek terakhir |
| `emergency_lights` | Lampu Emergency & Exit Sign (`type`) + kondisi & tanggal cek terakhir (tanpa QR) |
| `checklist_items` | Poin pengecekan per `category` (apar / emergency / exit_sign), bisa diubah tanpa ubah kode |
| `inspections` | Satu baris per pengecekan, untuk APAR (`extinguisher_id`) **atau** lampu (`emergency_light_id`). Riwayat tidak pernah ditimpa. |
| `inspection_results` | Hasil per poin checklist |
| `inspection_photos` | Foto inspeksi (disk `public`) |
| `maintenances` | Riwayat refill/servis + tanggal kadaluarsa lama & baru |
| `floor_layouts` | Gambar denah layout APAR & Hydrant (disk `public`, folder `layouts/`) |

Nama tabel dan kode memakai bahasa Inggris (mengikuti konvensi Laravel), sementara semua teks di tampilan memakai bahasa Indonesia.

## Tampilan responsif

Pengaturan responsif dipusatkan di beberapa komponen, jadi halaman cukup memakai komponen tersebut:

- **`<x-layouts.app>`**: di desktop tampil sidebar tetap; di HP sidebar jadi drawer (tombol ☰) ditambah **bottom navigation** dengan tombol Scan di tengah.
- **`<x-ui.responsive-list>`**: satu komponen untuk dua tampilan, yaitu tabel di layar ≥ 768px dan daftar kartu di HP. Isi lewat slot `table` dan `cards`.
- **`<x-ui.page-header>`**: judul dan tombol aksi otomatis bertumpuk di HP, ditambah tombol kembali.
- **`<x-ui.section>`**: form dua kolom (judul kiri, field kanan) di desktop, satu kolom di HP.

Contoh:

```blade
<x-ui.responsive-list :empty="$items->isEmpty()" empty-title="Belum ada data">
    <x-slot:table> ...<thead>/<tbody>... </x-slot:table>
    <x-slot:cards> ...kartu untuk HP... </x-slot:cards>
</x-ui.responsive-list>
```

## Tema & logo

Warna utama (`brand-50` … `brand-950` di `resources/css/app.css`) diambil dari biru logo. Gaya kartu gradien, sidebar putih, dan shortcut mengikuti referensi UI. Logo ada di `public/images/`:

- `logo.png`: logo lengkap dengan tulisan (halaman login versi mobile)
- `logo-mark.png`: singa saja (sidebar, stiker, favicon)
- `logo-mark-white.png`: versi putih untuk latar biru

## Perintah berguna

```bash
php artisan apar:reminder        # kirim pengingat sekarang
php artisan test                 # jalankan test (butuh composer install dengan dev dependencies)
npm run dev                      # Vite dev server dengan hot reload
```

Riwayat perubahan dicatat di [`docs/CHANGELOG.md`](docs/CHANGELOG.md).
