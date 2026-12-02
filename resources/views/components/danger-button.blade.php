<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-red-700 rounded-md text-white focus:outline-none']) }}>
    {{ $slot }}
</button>
