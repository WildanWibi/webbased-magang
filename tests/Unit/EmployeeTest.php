<?php

namespace Tests\Unit;

use App\Models\Employee;
use PHPUnit\Framework\TestCase;

class EmployeeTest extends TestCase
{
    public function test_initials_are_derived_from_first_two_words(): void
    {
        $employee = new Employee(['nama_lengkap' => 'Muhammad Wildan Wibisono']);
        $this->assertSame('MW', $employee->inisial);

        $singleWord = new Employee(['nama_lengkap' => 'Siti']);
        $this->assertSame('S', $singleWord->inisial);

        $blank = new Employee(['nama_lengkap' => '   ']);
        $this->assertSame('PG', $blank->inisial);
    }
}
