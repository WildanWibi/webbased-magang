<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $projectId = $this->route('project')?->id;

        return [
            'kode_project' => [
                'required',
                'string',
                'max:30',
                Rule::unique('projects', 'kode_project')->ignore($projectId),
            ],
            'nama_project' => ['required', 'string', 'max:140'],
            'department_id' => ['required', 'exists:departments,id'],
            'pic_employee_id' => ['nullable', 'exists:employees,id'],
            'status' => ['required', Rule::in(Project::STATUS_OPTIONS)],
            'tanggal_mulai' => ['required', 'date'],
            'target_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_project.required' => 'Kode project wajib diisi.',
            'kode_project.unique' => 'Kode project sudah digunakan.',
            'nama_project.required' => 'Nama project wajib diisi.',
            'department_id.required' => 'Departemen wajib dipilih.',
            'status.required' => 'Status project wajib dipilih.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'target_selesai.required' => 'Target selesai wajib diisi.',
            'target_selesai.after_or_equal' => 'Target selesai tidak boleh lebih awal dari tanggal mulai.',
        ];
    }
}
