@props(['method' => 'POST', 'action' => ''])

@php
    $method = strtoupper($method);
@endphp

<form method="{{ $method === 'GET' ? 'GET' : 'POST' }}" action="{{ $action }}" {{ $attributes->merge(['class' => 'max-w-2xl mx-auto space-y-6']) }}>
    @if ($method !== 'GET')
        @csrf
    @endif

    @if (! in_array($method, ['GET', 'POST'], true))
        @method($method)
    @endif

    {{ $slot }}
</form>
