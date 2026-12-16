<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $departmentId = $this->route('department')?->id;

        return [
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('departments', 'kode')->ignore($departmentId),
            ],
            'nama' => [
                'required',
                'string',
                'max:80',
                Rule::unique('departments', 'nama')->ignore($departmentId),
            ],
            'kepala_departemen' => ['nullable', 'string', 'max:120'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'status_aktif' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode departemen wajib diisi.',
            'kode.unique' => 'Kode departemen sudah digunakan.',
            'nama.required' => 'Nama departemen wajib diisi.',
            'nama.unique' => 'Nama departemen sudah terdaftar.',
            'status_aktif.required' => 'Status departemen wajib dipilih.',
        ];
    }
}
