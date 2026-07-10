<button {{ $attributes->merge(['type' => 'submit', 'class' => 'laurin-action border border-transparent text-sm']) }}>
    {{ $slot }}
</button>
