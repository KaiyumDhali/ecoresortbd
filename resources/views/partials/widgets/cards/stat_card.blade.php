@php
    $colors = [
        'primary' => '#4f46e5',
        'success' => '#059669',
        'danger'  => '#dc2626',
        'warning' => '#d97706',
        'info'    => '#0284c7',
        'dark'    => '#334155',
    ];
    $c = $colors[$color ?? 'primary'] ?? $colors['primary'];
@endphp

<div class="sc" style="--c: {{ $c }};">
    <div class="sc-label">{{ $title }}</div>
    <div class="sc-value">{{ $value }}</div>
    @isset($sub)
        <div class="sc-sub">{{ $sub }}</div>
    @endisset
</div>