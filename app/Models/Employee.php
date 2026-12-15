<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    public const UNDERPERFORM_THRESHOLD = 70;

    public const DEPARTEMEN_OPTIONS = [
        'IT',
        'Produksi',
        'HRD',
        'Finance',
        'Marketing',
        'Operasional',
    ];

    public const STATUS_KEPEGAWAIAN_OPTIONS = [
        'Tetap',
        'Kontrak',
        'Magang',
    ];

    public const JENIS_KELAMIN_OPTIONS = [
        'Laki-laki',
        'Perempuan',
    ];

    protected $fillable = [
        'nip',
        'nama_lengkap',
        'email',
        'no_telepon',
        'jenis_kelamin',
        'department_id',
        'departemen',
        'jabatan',
        'status_kepegawaian',
        'status_aktif',
        'tanggal_masuk',
        'gaji_pokok',
        'skor_kinerja',
        'catatan_kinerja',
        'alamat',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
            'tanggal_masuk' => 'date',
            'gaji_pokok' => 'integer',
            'skor_kinerja' => 'integer',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'pic_employee_id');
    }

    public function getIsUnderperformAttribute(): bool
    {
        return $this->skor_kinerja < self::UNDERPERFORM_THRESHOLD;
    }

    public function getKategoriKinerjaAttribute(): string
    {
        if ($this->skor_kinerja >= 85) {
            return 'Sangat Baik';
        }

        if ($this->skor_kinerja >= self::UNDERPERFORM_THRESHOLD) {
            return 'Baik';
        }

        return 'Underperform';
    }

    public function getInisialAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->nama_lengkap)) ?: [];
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials ?: 'PG';
    }
}
