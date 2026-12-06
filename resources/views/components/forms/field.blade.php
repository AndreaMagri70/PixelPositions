@props(['label' => null, 'name' => null, 'id' => null, 'bag' => 'default'])

@php
    $id ??= $name;
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    @if ($label !== null)
        <x-forms.label :for="$id">{{ $label }}</x-forms.label>
    @endif

    {{ $slot }}

    @if ($name !== null)
        <x-forms.error :name="$name" :bag="$bag" :id="$id.'-error'" />
    @endif
</div>
