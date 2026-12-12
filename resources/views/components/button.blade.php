@props(['type' => 'submit', 'variant' => 'primary'])

<button type="{{ $type }}" {{ $attributes->class(['btn', 'btn-' . $variant]) }}>
    {{ $slot }}
</button>