<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getGlobalSummary(): array
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::active()->count();

        $departmentRows = Employee::query()
            ->select('departemen', DB::raw('COUNT(*) as total'))
            ->groupBy('departemen')
            ->orderByDesc('total')
            ->get();

        $statusCounts = $this->countByColumn(Employee::class, 'status_kepegawaian');
        $genderCounts = $this->countByColumn(Employee::class, 'jenis_kelamin');
        $projectStatusCounts = $this->countByColumn(Project::class, 'status');

        $hiringByYear = $this->countHiringByYear();
        $largestDepartment = $departmentRows->first();

        $employees = Employee::query()
            ->with('department:id,nama')
            ->latest()
            ->latest('id')
            ->get([
                'id',
                'nip',
                'nama_lengkap',
                'jabatan',
                'departemen',
                'department_id',
                'status_kepegawaian',
                'status_aktif',
                'jenis_kelamin',
                'tanggal_masuk',
                'gaji_pokok',
            ]);

        $projects = Project::query()
            ->with('department:id,nama')
            ->get(['id', 'status', 'department_id', 'pic_employee_id']);

        return [
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
            'inactiveEmployees' => $totalEmployees - $activeEmployees,
            'activeDepartments' => Department::active()->count(),
            'totalDepartments' => Department::count(),
            'largestDepartmentName' => $largestDepartment?->departemen,
            'largestDepartmentTotal' => (int) ($largestDepartment?->total ?? 0),
            'totalPayroll' => (int) Employee::sum('gaji_pokok'),
            'averageSalary' => (int) round((float) (Employee::avg('gaji_pokok') ?? 0)),
            'permanentCount' => (int) ($statusCounts['Tetap'] ?? 0),
            'contractCount' => (int) ($statusCounts['Kontrak'] ?? 0),
            'internCount' => (int) ($statusCounts['Magang'] ?? 0),
            'maleCount' => (int) ($genderCounts['Laki-laki'] ?? 0),
            'femaleCount' => (int) ($genderCounts['Perempuan'] ?? 0),
            'totalProjects' => $projects->count(),
            'ongoingProjects' => (int) ($projectStatusCounts[Project::STATUS_ONGOING] ?? 0),
            'doneProjects' => (int) ($projectStatusCounts[Project::STATUS_DONE] ?? 0),
            'recentEmployees' => $employees->take(5)->values(),
            'chartData' => [
                'mode' => 'global',
                'departments' => [
                    'labels' => $departmentRows->pluck('departemen')->values()->all(),
                    'values' => $departmentRows->pluck('total')->map(fn ($v) => (int) $v)->values()->all(),
                ],
                'statuses' => $this->seriesFromOptions(Employee::STATUS_KEPEGAWAIAN_OPTIONS, $statusCounts),
                'hiringTrend' => [
                    'labels' => $hiringByYear->keys()->map(fn ($year) => (string) $year)->values()->all(),
                    'values' => $hiringByYear->values()->map(fn ($v) => (int) $v)->all(),
                ],
                'projects' => $this->seriesFromOptions(Project::STATUS_OPTIONS, $projectStatusCounts),
                'records' => [
                    'totalDepartments' => Department::count(),
                    'activeDepartments' => Department::active()->count(),
                    'employees' => $employees->map(fn (Employee $emp) => [
                        'id' => $emp->id,
                        'nip' => $emp->nip,
                        'nama' => $emp->nama_lengkap,
                        'jabatan' => $emp->jabatan,
                        'departemen' => $emp->departemen,
                        'status' => $emp->status_kepegawaian,
                        'aktif' => (bool) $emp->status_aktif,
                        'gender' => $emp->jenis_kelamin,
                        'tahun' => $emp->tanggal_masuk->format('Y'),
                        'masuk' => $emp->tanggal_masuk->format('d/m/Y'),
                        'gaji' => (int) $emp->gaji_pokok,
                        'showUrl' => route('employees.show', $emp),
                        'deptUrl' => $emp->department ? route('departments.show', $emp->department) : null,
                    ])->values()->all(),
                    'projects' => $projects->map(fn (Project $prj) => [
                        'status' => $prj->status,
                        'departemen' => $prj->department?->nama,
                        'picId' => $prj->pic_employee_id,
                    ])->values()->all(),
                ],
            ],
        ];
    }

    public function getDepartmentSummary(Department $department): array
    {
        $employees = $department->employees()
            ->orderBy('nama_lengkap')
            ->get();

        $projects = $department->projects()
            ->with('pic')
            ->latest()
            ->latest('id')
            ->get();

        $totalEmployees = $employees->count();
        $activeEmployees = $employees->where('status_aktif', true)->count();

        $statusCounts = $employees->countBy('status_kepegawaian');
        $projectStatusCounts = $projects->countBy('status');

        $projectStatusBreakdown = collect(Project::STATUS_OPTIONS)->mapWithKeys(
            fn (string $status) => [$status => (int) ($projectStatusCounts[$status] ?? 0)]
        );

        return [
            'department' => $department,
            'employees' => $employees,
            'projects' => $projects,
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
            'inactiveEmployees' => $totalEmployees - $activeEmployees,
            'averageSalary' => (int) round((float) ($employees->avg('gaji_pokok') ?? 0)),
            'totalPayroll' => (int) $employees->sum('gaji_pokok'),
            'projectStatusBreakdown' => $projectStatusBreakdown,
            'chartData' => [
                'mode' => 'department',
                'departmentStatuses' => $this->seriesFromOptions(Employee::STATUS_KEPEGAWAIAN_OPTIONS, $statusCounts),
                'departmentProjects' => $this->seriesFromOptions(Project::STATUS_OPTIONS, $projectStatusCounts),
            ],
        ];
    }

    /**
     * @param  class-string<Employee|Project>  $modelClass
     */
    private function countByColumn(string $modelClass, string $column): Collection
    {
        return $modelClass::query()
            ->select($column, DB::raw('COUNT(*) as total'))
            ->groupBy($column)
            ->pluck('total', $column);
    }

    private function countHiringByYear(): Collection
    {
        // Group in PHP so year extraction stays identical across SQLite and MySQL.
        return Employee::query()
            ->select('tanggal_masuk')
            ->orderBy('tanggal_masuk')
            ->get()
            ->groupBy(fn (Employee $employee) => $employee->tanggal_masuk->format('Y'))
            ->map->count();
    }

    /**
     * @param  list<string>  $options
     */
    private function seriesFromOptions(array $options, Collection $counts): array
    {
        return [
            'labels' => $options,
            'values' => array_map(fn (string $option) => (int) ($counts[$option] ?? 0), $options),
        ];
    }
}
