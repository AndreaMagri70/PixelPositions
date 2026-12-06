@props(['name', 'label' => null, 'value' => '1', 'checked' => false, 'id' => null, 'bag' => 'default'])

@php
    $id ??= $name;
    $errorKey = rtrim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $hasError = $errors->getBag($bag)->has($errorKey);
    $isChecked = session()->hasOldInput()
        ? in_array((string) $value, array_map('strval', (array) old($errorKey, [])), true)
        : (bool) $checked;
@endphp

<x-forms.field :name="$errorKey" :$id :$bag>
    <div class="flex items-center gap-3">
        <input type="checkbox" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}" @checked($isChecked)
            {{ $attributes->merge([
                'class' => 'size-4 rounded border-white/20 accent-blue-600',
                'aria-invalid' => $hasError ? 'true' : null,
                'aria-describedby' => $hasError ? $id.'-error' : null,
            ]) }}
        >
        <x-forms.label :for="$id">{{ $label ?? $slot }}</x-forms.label>
    </div>
</x-forms.field>
