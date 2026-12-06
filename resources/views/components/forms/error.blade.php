@props(['name', 'bag' => 'default'])

@error($name, $bag)
    <p {{ $attributes->merge(['class' => 'text-sm text-red-400', 'role' => 'alert']) }}>{{ $message }}</p>
@enderror
