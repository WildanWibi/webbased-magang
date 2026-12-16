<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_crud_projects(): void
    {
        $user = User::factory()->create();
        $department = Department::create(['kode' => 'DEPT-IT', 'nama' => 'IT', 'status_aktif' => true]);
        $employee = Employee::create([
            'nip' => 'IPG-2026-200',
            'nama_lengkap' => 'Hendra Wijaya',
            'email' => 'hendra@indoprima.co.id',
            'no_telepon' => '081200000200',
            'jenis_kelamin' => 'Laki-laki',
            'department_id' => $department->id,
            'departemen' => 'IT',
            'jabatan' => 'Senior Developer',
            'status_kepegawaian' => 'Tetap',
            'status_aktif' => true,
            'tanggal_masuk' => '2024-01-01',
            'gaji_pokok' => 11000000,
        ]);

        $this->actingAs($user)->post('/projects', [
            'kode_project' => 'PRJ-2026-99',
            'nama_project' => 'Integrasi ERP HRIS',
            'department_id' => $department->id,
            'pic_employee_id' => $employee->id,
            'status' => Project::STATUS_ONGOING,
            'tanggal_mulai' => '2026-12-01',
            'target_selesai' => '2027-02-01',
            'deskripsi' => 'Integrasi modul kepegawaian',
        ])->assertRedirect('/projects');

        $project = Project::where('kode_project', 'PRJ-2026-99')->firstOrFail();

        $this->actingAs($user)
            ->get("/employees/{$employee->id}")
            ->assertOk()
            ->assertSee('Integrasi ERP HRIS');

        $this->actingAs($user)->put("/projects/{$project->id}", [
            'kode_project' => 'PRJ-2026-99',
            'nama_project' => 'Integrasi ERP HRIS',
            'department_id' => $department->id,
            'pic_employee_id' => $employee->id,
            'status' => Project::STATUS_DONE,
            'tanggal_mulai' => '2026-12-01',
            'target_selesai' => '2027-02-01',
        ])->assertRedirect('/projects');

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'status' => Project::STATUS_DONE,
        ]);

        $this->actingAs($user)->delete("/projects/{$project->id}")->assertRedirect('/projects');
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }
}
