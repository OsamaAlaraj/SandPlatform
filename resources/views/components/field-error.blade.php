@if ($errors->has($field))
    <div class="field-error">
        {{ $errors->first($field) }}
    </div>
@endif