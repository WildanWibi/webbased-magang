<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status_aktif', true)->count();
        $inactiveEmployees = $totalEmployees - $activeEmployees;
        $departmentCount = Employee::distinct('departemen')->count('departemen');
        $totalPayroll = (int) Employee::sum('gaji_pokok');
        $averageSalary = (int) round((float) (Employee::avg('gaji_pokok') ?? 0));

        $departmentRows = Employee::query()
            ->select('departemen', DB::raw('COUNT(*) as total'))
            ->groupBy('departemen')
            ->orderByDesc('total')
            ->get();

        $largestDepartment = $departmentRows->first();

        $statusCounts = Employee::query()
            ->select('status_kepegawaian', DB::raw('COUNT(*) as total'))
            ->groupBy('status_kepegawaian')
            ->pluck('total', 'status_kepegawaian');

        $genderCounts = Employee::query()
            ->select('jenis_kelamin', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin');

        $hiringByYear = Employee::query()
            ->select('tanggal_masuk')
            ->orderBy('tanggal_masuk')
            ->get()
            ->groupBy(fn (Employee $employee) => $employee->tanggal_masuk->format('Y'))
            ->map->count();

        $recentEmployees = Employee::query()
            ->latest()
            ->take(6)
            ->get();

        $chartData = [
            'departments' => [
                'labels' => $departmentRows->pluck('departemen')->values()->all(),
                'values' => $departmentRows->pluck('total')->map(fn ($v) => (int) $v)->values()->all(),
            ],
            'statuses' => [
                'labels' => Employee::STATUS_KEPEGAWAIAN_OPTIONS,
                'values' => array_map(
                    fn (string $status) => (int) ($statusCounts[$status] ?? 0),
                    Employee::STATUS_KEPEGAWAIAN_OPTIONS
                ),
            ],
            'hiringTrend' => [
                'labels' => $hiringByYear->keys()->values()->all(),
                'values' => $hiringByYear->values()->map(fn ($v) => (int) $v)->all(),
            ],
        ];

        return view('dashboard.index', [
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
            'inactiveEmployees' => $inactiveEmployees,
            'departmentCount' => $departmentCount,
            'largestDepartmentName' => $largestDepartment?->departemen,
            'largestDepartmentTotal' => (int) ($largestDepartment?->total ?? 0),
            'totalPayroll' => $totalPayroll,
            'averageSalary' => $averageSalary,
            'permanentCount' => (int) ($statusCounts['Tetap'] ?? 0),
            'contractCount' => (int) ($statusCounts['Kontrak'] ?? 0),
            'internCount' => (int) ($statusCounts['Magang'] ?? 0),
            'maleCount' => (int) ($genderCounts['Laki-laki'] ?? 0),
            'femaleCount' => (int) ($genderCounts['Perempuan'] ?? 0),
            'recentEmployees' => $recentEmployees,
            'chartData' => $chartData,
        ]);
    }
}
