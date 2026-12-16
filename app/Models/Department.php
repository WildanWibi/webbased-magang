<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'kepala_departemen',
        'deskripsi',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status_aktif', true);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $status = $filters['status'] ?? null;
        if ($status === '1' || $status === '0') {
            $query->where('status_aktif', $status === '1');
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $nested) use ($search) {
                $nested->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('kepala_departemen', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function scopeWithSummaryMetrics(Builder $query): Builder
    {
        return $query->withCount([
            'employees',
            'employees as active_employees_count' => fn (Builder $q) => $q->where('status_aktif', true),
            'projects',
            'projects as ongoing_projects_count' => fn (Builder $q) => $q->where('status', Project::STATUS_ONGOING),
        ]);
    }

    public static function nextCode(): string
    {
        $sequence = (int) static::max('id') + 1;

        while (static::where('kode', $code = sprintf('DEPT-%02d', $sequence))->exists()) {
            $sequence++;
        }

        return $code;
    }
}
