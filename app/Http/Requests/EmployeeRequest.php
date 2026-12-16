<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id;

        return [
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('employees', 'nip')->ignore($employeeId),
            ],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('employees', 'email')->ignore($employeeId),
            ],
            'no_telepon' => ['required', 'string', 'max:25'],
            'jenis_kelamin' => ['required', Rule::in(Employee::JENIS_KELAMIN_OPTIONS)],
            'department_id' => ['required', 'exists:departments,id'],
            'jabatan' => ['required', 'string', 'max:80'],
            'status_kepegawaian' => ['required', Rule::in(Employee::STATUS_KEPEGAWAIAN_OPTIONS)],
            'status_aktif' => ['required', 'boolean'],
            'tanggal_masuk' => ['required', 'date'],
            'gaji_pokok' => ['required', 'integer', 'min:0'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar pada pegawai lain.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar pada pegawai lain.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'department_id.required' => 'Departemen wajib dipilih.',
            'department_id.exists' => 'Departemen yang dipilih tidak valid.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'status_kepegawaian.required' => 'Status kepegawaian wajib dipilih.',
            'status_aktif.required' => 'Status aktif wajib dipilih.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'gaji_pokok.required' => 'Gaji pokok wajib diisi.',
            'gaji_pokok.integer' => 'Gaji pokok harus berupa angka bulat.',
            'gaji_pokok.min' => 'Gaji pokok tidak boleh bernilai negatif.',
        ];
    }
}
