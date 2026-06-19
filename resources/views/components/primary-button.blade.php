<button {{ $attributes->merge(['type' => 'submit', 'class' => 'glass-btn']) }}>
    {{ $slot }}
</button>
