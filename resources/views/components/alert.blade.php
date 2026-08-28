@props(['type' => 'info'])

@php
    $styles = [
        'info'    => 'background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;',
        'success' => 'background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;'
    ];
@endphp

<div style="padding: 0.75rem 1rem; border-radius: 4px; margin-bottom: 1rem; {{ $styles[$type] ?? $styles['info'] }}">
    {{ $slot }}
</div>  