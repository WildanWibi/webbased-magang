<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@indoprima.co.id'],
            [
                'name' => 'Admin Indoprima',
                'password' => Hash::make('password123'),
            ]
        );

        $this->call([
            DepartmentSeeder::class,
            EmployeeSeeder::class,
            ProjectSeeder::class,
        ]);
    }
}
