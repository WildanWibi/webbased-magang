<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'kode' => 'DEPT-IT',
                'nama' => 'IT',
                'kepala_departemen' => 'Hendra Wijaya',
                'deskripsi' => 'Pengembangan sistem internal ERP/HRIS, infrastruktur jaringan pabrik, dan keamanan informasi.',
                'status_aktif' => true,
            ],
            [
                'kode' => 'DEPT-PRD',
                'nama' => 'Produksi',
                'kepala_departemen' => 'Budi Santoso',
                'deskripsi' => 'Manufaktur komponen otomotif (brake lining, wire harness, spring) dan kontrol kualitas lini produksi.',
                'status_aktif' => true,
            ],
            [
                'kode' => 'DEPT-HRD',
                'nama' => 'HRD',
                'kepala_departemen' => 'Siti Rahmawati',
                'deskripsi' => 'Rekrutmen, administrasi kepegawaian, dan pelatihan kompetensi karyawan.',
                'status_aktif' => true,
            ],
            [
                'kode' => 'DEPT-FIN',
                'nama' => 'Finance',
                'kepala_departemen' => 'Dewi Lestari',
                'deskripsi' => 'Akuntansi biaya manufaktur, perpajakan, pengendalian anggaran, dan audit internal.',
                'status_aktif' => true,
            ],
            [
                'kode' => 'DEPT-MKT',
                'nama' => 'Marketing',
                'kepala_departemen' => 'Rina Kusuma',
                'deskripsi' => 'Pemasaran produk OEM/aftermarket, hubungan distributor nasional, dan promosi digital.',
                'status_aktif' => true,
            ],
            [
                'kode' => 'DEPT-OPS',
                'nama' => 'Operasional',
                'kepala_departemen' => 'Eko Prasetyo',
                'deskripsi' => 'Manajemen gudang bahan baku, distribusi logistik, dan rantai pasok pengiriman.',
                'status_aktif' => true,
            ],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['kode' => $department['kode']],
                $department
            );
        }
    }
}
