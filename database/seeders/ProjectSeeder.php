<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $deptMap = Department::pluck('id', 'nama');
        $empMap = Employee::pluck('id', 'nip');

        $projects = [
            [
                'kode_project' => 'PRJ-2026-01',
                'nama_project' => 'Digitalisasi Portal HRIS & Direktori Pegawai',
                'department_id' => $deptMap['IT'] ?? 1,
                'pic_employee_id' => $empMap['IPG-2022-003'] ?? null,
                'status' => 'Ongoing',
                'tanggal_mulai' => '2026-09-01',
                'target_selesai' => '2026-12-30',
                'deskripsi' => 'Integrasi data pegawai, dashboard departemen, dan pelacakan project unit kerja.',
            ],
            [
                'kode_project' => 'PRJ-2026-02',
                'nama_project' => 'Upgrade Jaringan Fiber Optic Plant 2',
                'department_id' => $deptMap['IT'] ?? 1,
                'pic_employee_id' => $empMap['IPG-2023-007'] ?? null,
                'status' => 'Done',
                'tanggal_mulai' => '2026-04-10',
                'target_selesai' => '2026-08-15',
                'deskripsi' => 'Peningkatan bandwidth backbone dan redundansi switch area produksi.',
            ],
            [
                'kode_project' => 'PRJ-2026-03',
                'nama_project' => 'Otomasi Kalibrasi Lini Brake Lining B',
                'department_id' => $deptMap['Produksi'] ?? 2,
                'pic_employee_id' => $empMap['IPG-2021-001'] ?? null,
                'status' => 'Ongoing',
                'tanggal_mulai' => '2026-08-15',
                'target_selesai' => '2027-01-20',
                'deskripsi' => 'Pemasangan sensor presisi untuk menekan rasio reject komponen rem.',
            ],
            [
                'kode_project' => 'PRJ-2026-04',
                'nama_project' => 'Standarisasi QC ISO 9001 Batch 2026',
                'department_id' => $deptMap['Produksi'] ?? 2,
                'pic_employee_id' => $empMap['IPG-2022-005'] ?? null,
                'status' => 'Done',
                'tanggal_mulai' => '2026-02-01',
                'target_selesai' => '2026-07-30',
                'deskripsi' => 'Pembaruan SOP inspeksi kualitas dan dokumentasi audit lini manufaktur.',
            ],
            [
                'kode_project' => 'PRJ-2026-05',
                'nama_project' => 'Program Pelatihan & Kompetensi Karyawan Q4',
                'department_id' => $deptMap['HRD'] ?? 3,
                'pic_employee_id' => $empMap['IPG-2021-002'] ?? null,
                'status' => 'Ongoing',
                'tanggal_mulai' => '2026-10-05',
                'target_selesai' => '2026-12-28',
                'deskripsi' => 'Pelatihan teknis dan sertifikasi keselamatan kerja bagi karyawan lintas divisi.',
            ],
            [
                'kode_project' => 'PRJ-2026-06',
                'nama_project' => 'Audit Biaya Produksi & Rekonsiliasi Pajak Tahunan',
                'department_id' => $deptMap['Finance'] ?? 4,
                'pic_employee_id' => $empMap['IPG-2022-004'] ?? null,
                'status' => 'Ongoing',
                'tanggal_mulai' => '2026-11-01',
                'target_selesai' => '2027-01-15',
                'deskripsi' => 'Konsolidasi laporan keuangan akhir tahun dan verifikasi faktur pajak masukan.',
            ],
            [
                'kode_project' => 'PRJ-2026-07',
                'nama_project' => 'Ekspansi Katalog Digital Aftermarket 2027',
                'department_id' => $deptMap['Marketing'] ?? 5,
                'pic_employee_id' => $empMap['IPG-2023-006'] ?? null,
                'status' => 'Perencanaan',
                'tanggal_mulai' => '2026-12-10',
                'target_selesai' => '2027-03-31',
                'deskripsi' => 'Pembuatan katalog produk digital interaktif untuk jaringan distributor nasional.',
            ],
            [
                'kode_project' => 'PRJ-2026-08',
                'nama_project' => 'Penataan Barcode Rak Gudang Bahan Baku',
                'department_id' => $deptMap['Operasional'] ?? 6,
                'pic_employee_id' => $empMap['IPG-2023-009'] ?? null,
                'status' => 'Ditunda',
                'tanggal_mulai' => '2026-07-15',
                'target_selesai' => '2026-12-20',
                'deskripsi' => 'Menunggu pengiriman perangkat scanner nirkabel batch kedua dari vendor.',
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['kode_project' => $project['kode_project']],
                $project
            );
        }
    }
}
