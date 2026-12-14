
@props([
    'label',
    'name',
    'type' => 'text',
    'ajuda' => null,
    'value' => null,
])

<div class="mb-4">
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        value="{{ $value }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500'
        ]) }}
    >

    @if ($ajuda)
        <p class="mt-1 text-sm text-gray-500">
            {{ $ajuda }}
        </p>
    @endif

    @error($name)
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror
</div>
