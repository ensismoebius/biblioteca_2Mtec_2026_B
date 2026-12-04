
@props(['variante' => 'primario', 'type' => 'button'])

@php
    $estilos = match ($variante) {
        'primario' => 'bg-blue-600 hover:bg-blue-700 text-white',
        'secundario' => 'bg-gray-200 hover:bg-gray-300 text-gray-800',
        'perigo' => 'bg-red-600 hover:bg-red-700 text-white',
        default => 'bg-blue-600 hover:bg-blue-700 text-white',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => "inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-semibold transition-colors {$estilos}"
    ]) }}
>
    {{ $slot }}
</button>
