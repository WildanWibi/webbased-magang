<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only([
            'search',
            'department_id',
            'departemen',
            'status_kepegawaian',
            'status_aktif',
        ]);

        $employees = Employee::query()
            ->with('department')
            ->filter($filters)
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'departments' => Department::orderBy('nama')->get(),
            'statusKepegawaianOptions' => Employee::STATUS_KEPEGAWAIAN_OPTIONS,
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        return view('employees.create', [
            'departments' => Department::active()->orderBy('nama')->get(),
            'statusKepegawaianOptions' => Employee::STATUS_KEPEGAWAIAN_OPTIONS,
            'jenisKelaminOptions' => Employee::JENIS_KELAMIN_OPTIONS,
            'suggestedNip' => Employee::nextNip(),
            'selectedDepartmentId' => $request->integer('department_id') ?: null,
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $employee = Employee::create($this->withSyncedDepartmentName($request->validated()));

        return redirect()
            ->route('employees.index')
            ->with('success', "Data pegawai {$employee->nama_lengkap} berhasil ditambahkan.");
    }

    public function show(Employee $employee): View
    {
        $employee->load(['department', 'projects.department']);

        return view('employees.show', [
            'employee' => $employee,
        ]);
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
            'departments' => Department::query()
                ->active()
                ->orWhere('id', $employee->department_id)
                ->orderBy('nama')
                ->get(),
            'statusKepegawaianOptions' => Employee::STATUS_KEPEGAWAIAN_OPTIONS,
            'jenisKelaminOptions' => Employee::JENIS_KELAMIN_OPTIONS,
        ]);
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($this->withSyncedDepartmentName($request->validated()));

        return redirect()
            ->route('employees.index')
            ->with('success', "Data pegawai {$employee->nama_lengkap} berhasil diperbarui.");
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $nama = $employee->nama_lengkap;
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', "Data pegawai {$nama} berhasil dihapus.");
    }

    private function withSyncedDepartmentName(array $data): array
    {
        $data['departemen'] = Department::findOrFail($data['department_id'])->nama;

        return $data;
    }
}
