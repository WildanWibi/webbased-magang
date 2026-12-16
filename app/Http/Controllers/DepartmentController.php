<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status']);

        $departments = Department::query()
            ->withSummaryMetrics()
            ->filter($filters)
            ->orderByDesc('status_aktif')
            ->orderBy('nama')
            ->get();

        return view('departments.index', [
            'departments' => $departments,
            'activeCount' => Department::active()->count(),
            'inactiveCount' => Department::where('status_aktif', false)->count(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('departments.create', [
            'suggestedCode' => Department::nextCode(),
        ]);
    }

    public function store(DepartmentRequest $request): RedirectResponse
    {
        $department = Department::create($request->validated());

        return redirect()
            ->route('departments.index')
            ->with('success', "Departemen {$department->nama} berhasil ditambahkan.");
    }

    public function show(Department $department): View
    {
        return view('departments.show', $this->dashboardService->getDepartmentSummary($department));
    }

    public function edit(Department $department): View
    {
        return view('departments.edit', [
            'department' => $department,
        ]);
    }

    public function update(DepartmentRequest $request, Department $department): RedirectResponse
    {
        DB::transaction(function () use ($request, $department) {
            $department->update($request->validated());
            $department->employees()->update(['departemen' => $department->nama]);
        });

        return redirect()
            ->route('departments.index')
            ->with('success', "Data departemen {$department->nama} berhasil diperbarui.");
    }

    // Departments are deactivated instead of deleted to preserve employee history.
    public function toggleStatus(Department $department): RedirectResponse
    {
        $department->update(['status_aktif' => ! $department->status_aktif]);
        $label = $department->status_aktif ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Departemen {$department->nama} berhasil {$label}.");
    }
}
