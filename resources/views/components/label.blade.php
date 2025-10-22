@props(['class' => '', 'for' => ''])

<label 
    for="{{ $for }}"
    {{ $attributes->merge(['class' => 'form-label ' . $class]) }}
>
    {{ $slot }}
</label>
