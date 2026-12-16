<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $deptMap = Department::pluck('id', 'nama');

        $employees = [
            ['nip' => 'IPG-2021-001', 'nama_lengkap' => 'Budi Santoso', 'email' => 'budi.santoso@indoprima.co.id', 'no_telepon' => '081234560001', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Manager Produksi', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2021-03-15', 'gaji_pokok' => 12500000, 'alamat' => 'Jl. Ahmad Yani No. 45, Surabaya'],
            ['nip' => 'IPG-2021-002', 'nama_lengkap' => 'Siti Rahmawati', 'email' => 'siti.rahmawati@indoprima.co.id', 'no_telepon' => '081234560002', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'HRD', 'jabatan' => 'HR Manager', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2021-06-01', 'gaji_pokok' => 11800000, 'alamat' => 'Jl. Darmo Permai Selatan No. 12, Surabaya'],
            ['nip' => 'IPG-2022-003', 'nama_lengkap' => 'Hendra Wijaya', 'email' => 'hendra.wijaya@indoprima.co.id', 'no_telepon' => '081234560003', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'IT', 'jabatan' => 'Senior Full Stack Developer', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2022-02-10', 'gaji_pokok' => 11000000, 'alamat' => 'Perumahan Graha Famili Blok C-8, Surabaya'],
            ['nip' => 'IPG-2022-004', 'nama_lengkap' => 'Dewi Lestari', 'email' => 'dewi.lestari@indoprima.co.id', 'no_telepon' => '081234560004', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Finance', 'jabatan' => 'Senior Accounting', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2022-05-20', 'gaji_pokok' => 9200000, 'alamat' => 'Jl. Raya Gubeng No. 78, Surabaya'],
            ['nip' => 'IPG-2022-005', 'nama_lengkap' => 'Agus Setiawan', 'email' => 'agus.setiawan@indoprima.co.id', 'no_telepon' => '081234560005', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Supervisor QC', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2022-08-01', 'gaji_pokok' => 8500000, 'alamat' => 'Jl. Margomulyo Indah No. 22, Surabaya'],
            ['nip' => 'IPG-2023-006', 'nama_lengkap' => 'Rina Kusuma', 'email' => 'rina.kusuma@indoprima.co.id', 'no_telepon' => '081234560006', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Marketing', 'jabatan' => 'Marketing Executive', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2023-01-12', 'gaji_pokok' => 7800000, 'alamat' => 'Jl. Kertajaya Indah No. 19, Surabaya'],
            ['nip' => 'IPG-2023-007', 'nama_lengkap' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@indoprima.co.id', 'no_telepon' => '081234560007', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'IT', 'jabatan' => 'System Administrator', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2023-04-03', 'gaji_pokok' => 8400000, 'alamat' => 'Jl. Rungkut Asri Timur No. 5, Surabaya'],
            ['nip' => 'IPG-2023-008', 'nama_lengkap' => 'Putri Wulandari', 'email' => 'putri.wulandari@indoprima.co.id', 'no_telepon' => '081234560008', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Finance', 'jabatan' => 'Staff Pajak', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2023-07-17', 'gaji_pokok' => 6800000, 'alamat' => 'Jl. Manyar Kertoarjo No. 31, Surabaya'],
            ['nip' => 'IPG-2023-009', 'nama_lengkap' => 'Eko Prasetyo', 'email' => 'eko.prasetyo@indoprima.co.id', 'no_telepon' => '081234560009', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Operasional', 'jabatan' => 'Koordinator Logistik', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2023-09-05', 'gaji_pokok' => 7500000, 'alamat' => 'Jl. Raya Trosobo No. 14, Sidoarjo'],
            ['nip' => 'IPG-2024-010', 'nama_lengkap' => 'Nadia Permata', 'email' => 'nadia.permata@indoprima.co.id', 'no_telepon' => '081234560010', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'HRD', 'jabatan' => 'Recruitment Specialist', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2024-01-08', 'gaji_pokok' => 7200000, 'alamat' => 'Jl. Ngagel Jaya Selatan No. 9, Surabaya'],
            ['nip' => 'IPG-2024-011', 'nama_lengkap' => 'Dimas Pratama', 'email' => 'dimas.pratama@indoprima.co.id', 'no_telepon' => '081234560011', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Operator Mesin CNC', 'status_kepegawaian' => 'Kontrak', 'status_aktif' => true, 'tanggal_masuk' => '2024-03-18', 'gaji_pokok' => 5600000, 'alamat' => 'Jl. Raya Driyorejo No. 88, Gresik'],
            ['nip' => 'IPG-2024-012', 'nama_lengkap' => 'Ayu Kartika', 'email' => 'ayu.kartika@indoprima.co.id', 'no_telepon' => '081234560012', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Marketing', 'jabatan' => 'Digital Marketing Staff', 'status_kepegawaian' => 'Kontrak', 'status_aktif' => true, 'tanggal_masuk' => '2024-06-10', 'gaji_pokok' => 6200000, 'alamat' => 'Jl. Diponegoro No. 63, Surabaya'],
            ['nip' => 'IPG-2024-013', 'nama_lengkap' => 'Rizky Ramadhan', 'email' => 'rizky.ramadhan@indoprima.co.id', 'no_telepon' => '081234560013', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'IT', 'jabatan' => 'Backend Developer', 'status_kepegawaian' => 'Kontrak', 'status_aktif' => true, 'tanggal_masuk' => '2024-08-22', 'gaji_pokok' => 7900000, 'alamat' => 'Jl. Ketintang Baru No. 41, Surabaya'],
            ['nip' => 'IPG-2024-014', 'nama_lengkap' => 'Taufik Hidayat', 'email' => 'taufik.hidayat@indoprima.co.id', 'no_telepon' => '081234560014', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Operasional', 'jabatan' => 'Staff Gudang', 'status_kepegawaian' => 'Kontrak', 'status_aktif' => false, 'tanggal_masuk' => '2024-10-01', 'gaji_pokok' => 5200000, 'alamat' => 'Jl. Raya Waru No. 27, Sidoarjo'],
            ['nip' => 'IPG-2025-015', 'nama_lengkap' => 'Larasati Dewi', 'email' => 'larasati.dewi@indoprima.co.id', 'no_telepon' => '081234560015', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'Finance', 'jabatan' => 'Junior Auditor', 'status_kepegawaian' => 'Kontrak', 'status_aktif' => true, 'tanggal_masuk' => '2025-02-03', 'gaji_pokok' => 6500000, 'alamat' => 'Jl. Jemursari No. 102, Surabaya'],
            ['nip' => 'IPG-2025-016', 'nama_lengkap' => 'Bagus Saputra', 'email' => 'bagus.saputra@indoprima.co.id', 'no_telepon' => '081234560016', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Teknisi Maintenance', 'status_kepegawaian' => 'Tetap', 'status_aktif' => true, 'tanggal_masuk' => '2025-05-12', 'gaji_pokok' => 6700000, 'alamat' => 'Jl. Raya Menganti No. 17, Gresik'],
            ['nip' => 'IPG-2025-017', 'nama_lengkap' => 'Clara Wijaya', 'email' => 'clara.wijaya@indoprima.co.id', 'no_telepon' => '081234560017', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'IT', 'jabatan' => 'UI/UX Designer', 'status_kepegawaian' => 'Kontrak', 'status_aktif' => true, 'tanggal_masuk' => '2025-09-01', 'gaji_pokok' => 7400000, 'alamat' => 'Jl. Pakuwon Indah No. 34, Surabaya'],
            ['nip' => 'IPG-2025-018', 'nama_lengkap' => 'Yusuf Maulana', 'email' => 'yusuf.maulana@indoprima.co.id', 'no_telepon' => '081234560018', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'Produksi', 'jabatan' => 'Staff PPIC', 'status_kepegawaian' => 'Kontrak', 'status_aktif' => false, 'tanggal_masuk' => '2025-11-10', 'gaji_pokok' => 5900000, 'alamat' => 'Jl. Raya Krian No. 55, Sidoarjo'],
            ['nip' => 'IPG-2026-019', 'nama_lengkap' => 'Nabila Azzahra', 'email' => 'nabila.azzahra@indoprima.co.id', 'no_telepon' => '081234560019', 'jenis_kelamin' => 'Perempuan', 'departemen' => 'HRD', 'jabatan' => 'HR Intern', 'status_kepegawaian' => 'Magang', 'status_aktif' => true, 'tanggal_masuk' => '2026-07-01', 'gaji_pokok' => 3000000, 'alamat' => 'Jl. Keputih Tegal No. 18, Surabaya'],
            ['nip' => 'IPG-2026-020', 'nama_lengkap' => 'Muhammad Wildan Wibisono', 'email' => 'wildan.wibisono@indoprima.co.id', 'no_telepon' => '081234560020', 'jenis_kelamin' => 'Laki-laki', 'departemen' => 'IT', 'jabatan' => 'IT Full Stack Intern', 'status_kepegawaian' => 'Magang', 'status_aktif' => true, 'tanggal_masuk' => '2026-12-01', 'gaji_pokok' => 3500000, 'alamat' => 'Jl. Gebang Lor No. 25, Surabaya'],
        ];

        foreach ($employees as $employee) {
            $employee['department_id'] = $deptMap[$employee['departemen']] ?? null;
            Employee::updateOrCreate(
                ['nip' => $employee['nip']],
                $employee
            );
        }
    }
}
