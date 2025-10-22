@props([
    'type' => 'text',
    'class' => '',
    'placeholder' => '',
    'value' => '',
    'name' => '',
    'id' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false
])

<input 
    type="{{ $type }}"
    name="{{ $name }}"
    id="{{ $id }}"
    placeholder="{{ $placeholder }}"
    value="{{ $value }}"
    {{ $required ? 'required' : '' }}
    {{ $disabled ? 'disabled' : '' }}
    {{ $readonly ? 'readonly' : '' }}
    {{ $attributes->merge(['class' => 'form-control ' . $class]) }}
/>
