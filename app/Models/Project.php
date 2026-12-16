<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasFactory;

    public const STATUS_PLANNING = 'Perencanaan';

    public const STATUS_ONGOING = 'Ongoing';

    public const STATUS_DONE = 'Done';

    public const STATUS_ON_HOLD = 'Ditunda';

    public const STATUS_OPTIONS = [
        self::STATUS_PLANNING,
        self::STATUS_ONGOING,
        self::STATUS_DONE,
        self::STATUS_ON_HOLD,
    ];

    protected $fillable = [
        'kode_project',
        'nama_project',
        'department_id',
        'pic_employee_id',
        'status',
        'tanggal_mulai',
        'target_selesai',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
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

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $nested) use ($search) {
                $nested->where('nama_project', 'like', "%{$search}%")
                    ->orWhere('kode_project', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query;
    }

    public static function nextCode(): string
    {
        $year = now()->format('Y');
        $sequence = (int) static::max('id') + 1;

        while (static::where('kode_project', $code = sprintf('PRJ-%s-%02d', $year, $sequence))->exists()) {
            $sequence++;
        }

        return $code;
    }
}
