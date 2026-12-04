@props(['status' => 'disponivel'])

@php
    $estilos = match ($status) {
        'disponivel' => 'bg-green-100 text-green-800',
        'emprestado' => 'bg-blue-100 text-blue-800',
        'atrasado' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',
    };
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {$estilos}"
]) }}>
    {{ $slot }}
</span>
