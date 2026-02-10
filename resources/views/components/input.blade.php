@props(['disabled' => false, 'field' => null])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'form-input' . ($field && $errors->has($field) ? ' error' : '')]) !!}>
