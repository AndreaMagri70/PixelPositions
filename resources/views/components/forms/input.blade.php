@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'id' => null, 'bag' => 'default'])

@php
    $id ??= $name;
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->getBag($bag)->has($errorKey);
    $restoresValue = ! in_array($type, ['password', 'file'], true);
@endphp

<x-forms.field :$label :name="$errorKey" :$id :$bag>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $id }}"
        @if ($restoresValue) value="{{ old($errorKey, $value) }}" @endif
        {{ $attributes->merge([
            'class' => 'rounded-xl bg-white/10 border border-white/20 px-4 py-3 w-full focus:outline-2 focus:outline-blue-500',
            'aria-invalid' => $hasError ? 'true' : null,
            'aria-describedby' => $hasError ? $id.'-error' : null,
        ]) }}
    >
</x-forms.field>
