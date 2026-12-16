# Indoprima HRIS - Sistem Manajemen Pegawai, Departemen, dan Project

Aplikasi web Full Stack berbasis **Laravel**, **Tailwind CSS**, dan **Chart.js** untuk manajemen data pegawai, struktur departemen, dan pemantauan project (Technical Test IT Intern Full Stack Developer PT. Indoprima Gemilang).

## Fitur Utama
1. **Autentikasi (Login & Logout):** Validasi input melalui FormRequest, proteksi route (`auth` dan `guest`), serta tombol Isi Otomatis akun demo.
2. **Dashboard Global (Cross-Filtering Interaktif):** KPI eksekutif, grafik Chart.js dinamis (sebaran departemen, status kepegawaian, status project, tren penerimaan tahunan), rasio jenis kelamin, dan tabel 5 pegawai terbaru. Seluruh grafik mendukung klik cross-filtering ala Power BI tanpa reload halaman (termasuk kombinasi multi-filter dan tombol reset).
3. **Manajemen Departemen & Dashboard Unit:** Tambah, edit, dan **aktifkan/nonaktifkan** departemen (tanpa hard delete agar riwayat pegawai tetap terjaga), serta dashboard khusus per departemen beserta pegawai dan project unit.
4. **Manajemen Data Pegawai (CRUD):** Pencarian, filter departemen, status kepegawaian, dan keaktifan; detail pegawai menampilkan daftar project yang ditangani sebagai PIC.
5. **Manajemen Project (CRUD):** Tracking project lintas departemen (`Perencanaan`, `Ongoing`, `Done`, `Ditunda`), PIC pegawai, dan filter status/departemen.

## Struktur Folder
```text
app/
├── Http/
│   ├── Controllers/        # Thin controllers (Auth, Dashboard, Department, Employee, Project)
│   └── Requests/           # Validasi & pesan error terpusat per aksi (FormRequest)
├── Models/                 # Eloquent models, relasi, konstanta domain, dan query scope
└── Services/
    └── DashboardService.php # Agregasi KPI & payload Chart.js (global dan per departemen)
database/
├── migrations/             # Skema users, employees, departments, dan projects
└── seeders/                # Data awal (admin, 6 departemen, 20 pegawai, 8 project)
resources/
├── css/app.css             # Token tema resmi Indoprima (Tailwind v4)
├── js/
│   ├── app.js              # Entry point registrasi modul
│   ├── charts.js           # Helper Chart.js terpusat & palet warna
│   ├── select.js           # Komponen custom dropdown (<select>) dengan navigasi keyboard
│   └── ui.js               # Interaksi UI (nav mobile, modal hapus, autofill, loading submit)
└── views/
    ├── auth/               # Halaman login
    ├── components/         # Komponen Blade reusable (badge, status-badge, delete-modal, form-errors, nav-link)
    ├── dashboard/          # Dashboard global
    ├── departments/        # Daftar, form, dan dashboard per departemen
    ├── employees/          # Direktori, form, dan detail pegawai
    ├── layouts/app.blade.php
    └── projects/           # Daftar dan form project
routes/
└── web.php                 # Definisi route guest & auth
tests/
├── Feature/                # Test integrasi per domain (Auth, Department, Employee, Project)
└── Unit/                   # Test logika model (EmployeeTest)
```

## Akun Demo
- **Email:** `admin@indoprima.co.id`
- **Password:** `password123`

## Cara Menjalankan di Lokal
```bash
composer install
npm install
npm run build
php artisan migrate:fresh --seed
php artisan serve
```
Buka `http://127.0.0.1:8000` di browser.

## Pengujian & Standar Kode
```bash
php artisan test
./vendor/bin/pint --test
```
