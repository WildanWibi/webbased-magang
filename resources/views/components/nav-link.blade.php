@props([
    'href',
    'active' => false,
    'mobile' => false,
])

@if ($mobile)
    <a href="{{ $href }}"
        @class([
            'flex min-h-11 items-center rounded px-3 text-sm font-medium',
            'bg-white/10 text-white' => $active,
            'text-[#c4d1e3] hover:bg-white/5 hover:text-white' => ! $active,
        ])>
        {{ $slot }}
    </a>
@else
    <a href="{{ $href }}"
        @class([
            'relative flex h-16 items-center px-3 text-sm font-medium transition-colors',
            'text-white' => $active,
            'text-[#c4d1e3] hover:text-white' => ! $active,
        ])>
        {{ $slot }}
        @if ($active)
            <span class="absolute inset-x-3 bottom-0 h-0.5 bg-crimson" aria-hidden="true"></span>
        @endif
    </a>
@endif
