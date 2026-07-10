<button {{ $attributes->merge(['type' => 'button', 'class' => 'laurin-ghost text-sm disabled:cursor-not-allowed disabled:opacity-50']) }}>
    {{ $slot }}
</button>
