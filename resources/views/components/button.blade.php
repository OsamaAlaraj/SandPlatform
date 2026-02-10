<button {{ $attributes->merge(['type' => 'submit', 'class' => 'submit-btn']) }}>
    {{ $slot }}
</button>
