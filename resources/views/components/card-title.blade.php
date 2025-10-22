@props(['class' => ''])

<h3 {{ $attributes->merge(['class' => 'card-title ' . $class]) }}>
    {{ $slot }}
</h3>
