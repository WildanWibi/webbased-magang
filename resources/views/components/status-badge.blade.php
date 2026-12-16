@props([
    'type',
    'value',
    'label' => null,
    'mono' => false,
])

@php
    use App\Models\Project;

    [$variant, $defaultLabel] = match ($type) {
        'employment' => match ($value) {
            'Tetap' => ['info', 'Tetap'],
            'Kontrak' => ['warning', 'Kontrak'],
            'Magang' => ['success', 'Magang'],
            default => ['neutral', (string) $value],
        },
        'project' => match ($value) {
            Project::STATUS_DONE => ['success', Project::STATUS_DONE],
            Project::STATUS_ONGOING => ['info', Project::STATUS_ONGOING],
            Project::STATUS_ON_HOLD => ['danger', Project::STATUS_ON_HOLD],
            default => ['neutral', (string) $value],
        },
        'active' => $value
            ? ['success', 'Aktif']
            : ['danger', 'Non-aktif'],
        default => ['neutral', (string) $value],
    };
@endphp

<x-badge :variant="$variant" :mono="$mono" {{ $attributes }}>
    {{ $label ?? $defaultLabel }}
</x-badge>
