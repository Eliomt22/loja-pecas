<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-red-600 rounded-md text-white hover:bg-red-700 focus:outline-none']) }}>
    {{ $slot }}
</button>
