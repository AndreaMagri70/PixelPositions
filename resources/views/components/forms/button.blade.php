@props(['type' => 'submit'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'rounded-xl bg-blue-700 px-6 py-3 font-bold hover:bg-blue-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
