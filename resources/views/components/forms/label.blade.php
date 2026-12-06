@props(['name' => null, 'for' => null])

@php
    $for ??= $name;
@endphp

<label @if ($for !== null) for="{{ $for }}" @endif {{ $attributes->merge(['class' => 'block font-bold']) }}>
    {{ $slot }}
</label>
