<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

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
        'alamat',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
            'tanggal_masuk' => 'date',
            'gaji_pokok' => 'integer',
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

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status_aktif', true);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $nested) use ($search) {
                $nested->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        } elseif (! empty($filters['departemen'])) {
            $query->where('departemen', $filters['departemen']);
        }

        if (! empty($filters['status_kepegawaian'])) {
            $query->where('status_kepegawaian', $filters['status_kepegawaian']);
        }

        $statusAktif = $filters['status_aktif'] ?? null;
        if ($statusAktif === '1' || $statusAktif === '0') {
            $query->where('status_aktif', $statusAktif === '1');
        }

        return $query;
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

    public static function nextNip(): string
    {
        $year = now()->format('Y');
        $sequence = (int) static::max('id') + 1;

        while (static::where('nip', $nip = sprintf('IPG-%s-%03d', $year, $sequence))->exists()) {
            $sequence++;
        }

        return $nip;
    }
}
