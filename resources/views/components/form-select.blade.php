@props([
    'label',
    'name',
    'options' => [],
    'selected' => '',
    'placeholder' => null,
    'id' => null,
])

@php
    $fieldId = $id ?? $name;
    $currentValue = old($name, $selected);
@endphp

<div>
    <label for="{{ $fieldId }}" class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
    </label>
    <select
        id="{{ $fieldId }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30',
        ]) }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
            @php
                $value = is_int($optionValue) ? $optionLabel : $optionValue;
            @endphp
            <option value="{{ $value }}" {{ (string) $currentValue === (string) $value ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
