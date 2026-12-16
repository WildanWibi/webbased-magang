<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_view_dashboard_and_toggle_department_status(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/departments', [
            'kode' => 'DEPT-RD',
            'nama' => 'Research & Development',
            'kepala_departemen' => 'Rudi Hartono',
            'deskripsi' => 'Riset material otomotif',
            'status_aktif' => '1',
        ])->assertRedirect('/departments');

        $department = Department::where('kode', 'DEPT-RD')->firstOrFail();

        $this->actingAs($user)
            ->get("/departments/{$department->id}")
            ->assertOk()
            ->assertSee('Research & Development')
            ->assertSee('Status Project Unit');

        $this->actingAs($user)
            ->patch("/departments/{$department->id}/toggle-status")
            ->assertRedirect();

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'status_aktif' => false,
        ]);

        $this->actingAs($user)
            ->patch("/departments/{$department->id}/toggle-status")
            ->assertRedirect();

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'status_aktif' => true,
        ]);
    }

    public function test_renaming_department_syncs_employee_department_column(): void
    {
        $user = User::factory()->create();
        $department = Department::create([
            'kode' => 'DEPT-IT',
            'nama' => 'IT',
            'status_aktif' => true,
        ]);

        $employee = Employee::create([
            'nip' => 'IPG-2026-101',
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@indoprima.co.id',
            'no_telepon' => '081200000001',
            'jenis_kelamin' => 'Laki-laki',
            'department_id' => $department->id,
            'departemen' => 'IT',
            'jabatan' => 'Developer',
            'status_kepegawaian' => 'Tetap',
            'status_aktif' => true,
            'tanggal_masuk' => '2026-01-10',
            'gaji_pokok' => 8000000,
        ]);

        $this->actingAs($user)->put("/departments/{$department->id}", [
            'kode' => 'DEPT-IT',
            'nama' => 'Information Technology',
            'kepala_departemen' => 'Hendra Wijaya',
            'status_aktif' => '1',
        ])->assertRedirect('/departments');

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'departemen' => 'Information Technology',
        ]);
    }
}
