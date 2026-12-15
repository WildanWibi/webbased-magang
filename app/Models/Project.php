<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasFactory;

    public const STATUS_OPTIONS = [
        'Perencanaan',
        'Ongoing',
        'Done',
        'Ditunda',
    ];

    protected $fillable = [
        'kode_project',
        'nama_project',
        'department_id',
        'pic_employee_id',
        'status',
        'progres',
        'tanggal_mulai',
        'target_selesai',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'progres' => 'integer',
            'tanggal_mulai' => 'date',
            'target_selesai' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'pic_employee_id');
    }
}
