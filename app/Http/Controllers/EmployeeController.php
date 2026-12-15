<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Employee::query();

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        if ($departemen = $request->input('departemen')) {
            $query->where('departemen', $departemen);
        }

        if ($statusKepegawaian = $request->input('status_kepegawaian')) {
            $query->where('status_kepegawaian', $statusKepegawaian);
        }

        $statusAktif = $request->input('status_aktif');
        if ($statusAktif === '1' || $statusAktif === '0') {
            $query->where('status_aktif', $statusAktif === '1');
        }

        $employees = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'departemenOptions' => Employee::DEPARTEMEN_OPTIONS,
            'statusKepegawaianOptions' => Employee::STATUS_KEPEGAWAIAN_OPTIONS,
            'filters' => $request->only(['search', 'departemen', 'status_kepegawaian', 'status_aktif']),
        ]);
    }

    public function create(): View
    {
        return view('employees.create', [
            'departemenOptions' => Employee::DEPARTEMEN_OPTIONS,
            'statusKepegawaianOptions' => Employee::STATUS_KEPEGAWAIAN_OPTIONS,
            'jenisKelaminOptions' => Employee::JENIS_KELAMIN_OPTIONS,
            'suggestedNip' => $this->generateNextNip(),
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $employee = Employee::create($request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', "Data pegawai {$employee->nama_lengkap} berhasil ditambahkan.");
    }

    public function show(Employee $employee): View
    {
        return view('employees.show', [
            'employee' => $employee,
        ]);
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
            'departemenOptions' => Employee::DEPARTEMEN_OPTIONS,
            'statusKepegawaianOptions' => Employee::STATUS_KEPEGAWAIAN_OPTIONS,
            'jenisKelaminOptions' => Employee::JENIS_KELAMIN_OPTIONS,
        ]);
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validated());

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

    private function generateNextNip(): string
    {
        $year = now()->format('Y');
        $nextNumber = (int) Employee::max('id') + 1;

        return sprintf('IPG-%s-%03d', $year, $nextNumber);
    }
}
