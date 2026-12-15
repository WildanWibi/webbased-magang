<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/employees')->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@indoprima.co.id',
            'password' => bcrypt('password123'),
        ]);

        $this->post('/login', [
            'email' => 'admin@indoprima.co.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', [
            'email' => 'admin@indoprima.co.id',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_view_dashboard_and_crud_employees(): void
    {
        $user = User::factory()->create();

        // Create
        $createResponse = $this->actingAs($user)->post('/employees', [
            'nip' => 'IPG-2026-999',
            'nama_lengkap' => 'Andi Wijaya',
            'email' => 'andi.wijaya@indoprima.co.id',
            'no_telepon' => '081234567890',
            'jenis_kelamin' => 'Laki-laki',
            'departemen' => 'IT',
            'jabatan' => 'Full Stack Developer',
            'status_kepegawaian' => 'Tetap',
            'status_aktif' => '1',
            'tanggal_masuk' => '2026-12-01',
            'gaji_pokok' => 8500000,
            'alamat' => 'Surabaya',
        ]);

        $createResponse->assertRedirect('/employees');
        $this->assertDatabaseHas('employees', [
            'nip' => 'IPG-2026-999',
            'nama_lengkap' => 'Andi Wijaya',
        ]);

        $employee = Employee::where('nip', 'IPG-2026-999')->firstOrFail();

        // Read (Dashboard, Index with Search, Detail)
        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Sebaran Pegawai per Departemen')
            ->assertSee('Andi Wijaya');

        $this->actingAs($user)
            ->get('/employees?search=Andi&departemen=IT')
            ->assertOk()
            ->assertSee('Andi Wijaya');

        $this->actingAs($user)
            ->get("/employees/{$employee->id}")
            ->assertOk()
            ->assertSee('IPG-2026-999');

        // Update
        $this->actingAs($user)
            ->put("/employees/{$employee->id}", [
                'nip' => 'IPG-2026-999',
                'nama_lengkap' => 'Andi Wijaya Updated',
                'email' => 'andi.wijaya@indoprima.co.id',
                'no_telepon' => '081234567899',
                'jenis_kelamin' => 'Laki-laki',
                'departemen' => 'Finance',
                'jabatan' => 'Finance Manager',
                'status_kepegawaian' => 'Kontrak',
                'status_aktif' => '0',
                'tanggal_masuk' => '2026-12-01',
                'gaji_pokok' => 9500000,
                'alamat' => 'Sidoarjo',
            ])
            ->assertRedirect('/employees');

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'nama_lengkap' => 'Andi Wijaya Updated',
            'departemen' => 'Finance',
            'status_aktif' => false,
        ]);

        // Delete
        $this->actingAs($user)
            ->delete("/employees/{$employee->id}")
            ->assertRedirect('/employees');

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }
}
