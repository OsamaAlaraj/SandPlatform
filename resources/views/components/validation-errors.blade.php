@if ($errors->any())
    <div class="error-message" {{ $attributes }}>
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
