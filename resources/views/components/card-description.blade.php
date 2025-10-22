@props(['class' => ''])

<p {{ $attributes->merge(['class' => 'text-muted ' . $class]) }}>
    {{ $slot }}
</p>
