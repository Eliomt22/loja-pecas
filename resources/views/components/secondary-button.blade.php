<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white rounded-md text-gray-900 focus:outline-none']) }}>
    {{ $slot }}
</button>
