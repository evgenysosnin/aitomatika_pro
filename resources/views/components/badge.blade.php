@props([
    'variant' => 'primary',
    'class' => ''
])

@php
$baseClasses = 'badge';

$variants = [
    'primary' => 'bg-primary',
    'secondary' => 'bg-secondary',
    'success' => 'bg-success',
    'danger' => 'bg-danger',
    'warning' => 'bg-warning',
    'info' => 'bg-info',
    'light' => 'bg-light text-dark',
    'dark' => 'bg-dark',
];

$classes = $baseClasses . ' ' . $variants[$variant] . ' ' . $class;
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
