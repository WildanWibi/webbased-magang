# Indoprima HRIS — Sistem Manajemen Data Pegawai

Aplikasi web Full Stack berbasis **Laravel** untuk manajemen data pegawai dan visualisasi dashboard (Technical Test IT Intern Full Stack Developer — PT. Indoprima Gemilang).

## Fitur Utama
1. **Autentikasi (Login & Logout)**
   - Halaman masuk aplikasi dengan validasi input dan pesan error yang jelas.
   - Proteksi route menggunakan middleware `auth` dan `guest`.
2. **Dashboard Grafik Dinamis**
   - Kartu ringkasan KPI: Total Pegawai, Pegawai Aktif, Jumlah Departemen, Rata-rata Gaji Pokok.
   - 4 grafik interaktif (Chart.js) yang otomatis berubah mengikuti data di database:
     - Distribusi Pegawai per Departemen (Bar Chart)
     - Komposisi Status Kepegawaian: Tetap, Kontrak, Magang (Doughnut Chart)
     - Tren Pegawai Masuk per Tahun (Line Chart)
     - Komposisi Jenis Kelamin (Pie Chart)
   - Tabel 5 pegawai terbaru.
3. **Manajemen Data Pegawai (CRUD)**
   - **Read:** Tabel pegawai lengkap dengan pencarian (Nama/NIP/Email/Jabatan), filter (Departemen, Status Kepegawaian, Status Aktif), dan pagination.
   - **Create:** Form tambah pegawai baru dengan validasi field & saran NIP otomatis.
   - **Detail & Update:** Halaman detail pegawai dan form edit data.
   - **Delete:** Hapus pegawai dilengkapi modal konfirmasi.

## Akun Demo
- **Email:** `admin@indoprima.co.id`
- **Password:** `password123`

## Cara Menjalankan di Lokal
```bash
composer install
npm install
npm run build
php artisan migrate --seed
php artisan serve
```
Lalu buka `http://127.0.0.1:8000` di browser.
