@props(['nome', 'rotulo', 'tipo' => 'text', 'valor' => ''])

<div>
    <label for="{{ $nome }}" class="block font-medium">{{ $rotulo }}</label>

    @if ($tipo === 'textarea')
        <textarea id="{{ $nome }}" name="{{ $nome }}" rows="4" class="mt-1 w-full rounded border-gray-300">{{ old($nome, $valor) }}</textarea>
    @else
        <input id="{{ $nome }}" name="{{ $nome }}" type="{{ $tipo }}" value="{{ old($nome, $valor) }}"
            {{ $attributes->merge(['class' => 'mt-1 w-full rounded border-gray-300']) }}>
    @endif

    @error($nome)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
