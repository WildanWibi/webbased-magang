<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_crud_employees_and_filter_by_department(): void
    {
        $user = User::factory()->create();
        $itDept = Department::create(['kode' => 'DEPT-IT', 'nama' => 'IT', 'status_aktif' => true]);
        $finDept = Department::create(['kode' => 'DEPT-FIN', 'nama' => 'Finance', 'status_aktif' => true]);

        $this->actingAs($user)->post('/employees', [
            'nip' => 'IPG-2026-999',
            'nama_lengkap' => 'Andi Wijaya',
            'email' => 'andi.wijaya@indoprima.co.id',
            'no_telepon' => '081234567890',
            'jenis_kelamin' => 'Laki-laki',
            'department_id' => $itDept->id,
            'jabatan' => 'Full Stack Developer',
            'status_kepegawaian' => 'Tetap',
            'status_aktif' => '1',
            'tanggal_masuk' => '2026-12-01',
            'gaji_pokok' => 8500000,
            'alamat' => 'Surabaya',
        ])->assertRedirect('/employees');

        $employee = Employee::where('nip', 'IPG-2026-999')->firstOrFail();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Sebaran Pegawai per Departemen')
            ->assertSee('Pegawai Terbaru')
            ->assertSee('Andi Wijaya')
            ->assertSee('"hiringTrend":{"labels":["2026"],"values":[1]}', false);

        $this->actingAs($user)
            ->get("/employees?department_id={$itDept->id}&search=Andi")
            ->assertOk()
            ->assertSee('Andi Wijaya');

        $this->actingAs($user)->put("/employees/{$employee->id}", [
            'nip' => 'IPG-2026-999',
            'nama_lengkap' => 'Andi Wijaya Updated',
            'email' => 'andi.wijaya@indoprima.co.id',
            'no_telepon' => '081234567899',
            'jenis_kelamin' => 'Laki-laki',
            'department_id' => $finDept->id,
            'jabatan' => 'Finance Manager',
            'status_kepegawaian' => 'Kontrak',
            'status_aktif' => '0',
            'tanggal_masuk' => '2026-12-01',
            'gaji_pokok' => 9500000,
            'alamat' => 'Sidoarjo',
        ])->assertRedirect('/employees');

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'nama_lengkap' => 'Andi Wijaya Updated',
            'departemen' => 'Finance',
            'status_aktif' => false,
        ]);

        $this->actingAs($user)->delete("/employees/{$employee->id}")->assertRedirect('/employees');
        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }
}
