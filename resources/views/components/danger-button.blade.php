<button {{ $attributes->merge(['type' => 'submit', 'class' => 'laurin-danger text-sm focus:outline-none focus-visible:ring-4 focus-visible:ring-red-200']) }}>
    {{ $slot }}
</button>
