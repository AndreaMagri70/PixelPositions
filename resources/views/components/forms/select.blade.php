@props(['name', 'label' => null, 'options' => [], 'value' => null, 'id' => null, 'bag' => 'default'])

@php
    $id ??= $name;
    $errorKey = rtrim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $selectedValue = old($errorKey, $value);
    $hasError = $errors->getBag($bag)->has($errorKey);
@endphp

<x-forms.field :$label :name="$errorKey" :$id :$bag>
    <select name="{{ $name }}" id="{{ $id }}" {{ $attributes->merge([
        'class' => 'rounded-xl bg-black border border-white/20 px-4 py-3 w-full focus:outline-2 focus:outline-blue-500',
        'aria-invalid' => $hasError ? 'true' : null,
        'aria-describedby' => $hasError ? $id.'-error' : null,
    ]) }}>
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected(in_array((string) $optionValue, array_map('strval', (array) $selectedValue), true))>{{ $optionLabel }}</option>
        @endforeach

        {{ $slot }}
    </select>
</x-forms.field>
