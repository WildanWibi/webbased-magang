<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'department_id', 'status']);

        $projects = Project::query()
            ->with(['department', 'pic'])
            ->filter($filters)
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statusCounts = Project::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('projects.index', [
            'projects' => $projects,
            'departments' => Department::orderBy('nama')->get(),
            'statusOptions' => Project::STATUS_OPTIONS,
            'statusCounts' => $statusCounts,
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        return view('projects.create', [
            'departments' => Department::active()->orderBy('nama')->get(),
            'employees' => Employee::active()->orderBy('nama_lengkap')->get(),
            'statusOptions' => Project::STATUS_OPTIONS,
            'suggestedCode' => Project::nextCode(),
            'selectedDepartmentId' => $request->integer('department_id') ?: null,
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = Project::create($request->validated());

        return redirect()
            ->route('projects.index')
            ->with('success', "Project {$project->nama_project} berhasil ditambahkan.");
    }

    public function edit(Project $project): View
    {
        return view('projects.edit', [
            'project' => $project,
            'departments' => Department::query()
                ->active()
                ->orWhere('id', $project->department_id)
                ->orderBy('nama')
                ->get(),
            'employees' => Employee::orderBy('nama_lengkap')->get(),
            'statusOptions' => Project::STATUS_OPTIONS,
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return redirect()
            ->route('projects.index')
            ->with('success', "Project {$project->nama_project} berhasil diperbarui.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        $nama = $project->nama_project;
        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', "Project {$nama} berhasil dihapus.");
    }
}
