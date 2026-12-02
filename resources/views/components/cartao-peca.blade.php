@props(['peca'])

<article class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
    @if ($peca->imagem_url)
        <img src="{{ $peca->imagem_url }}" alt="{{ $peca->nome }}" class="h-44 w-full object-cover border-b-2 border-gray-900">
    @else
        <div class="h-44 flex items-center justify-center bg-gray-300 text-gray-700 border-b-2 border-gray-900">Sem imagem</div>
    @endif

    <div class="p-4 flex flex-col flex-1">
        <h3 class="font-semibold text-lg">{{ $peca->nome }}</h3>
        <p class="text-sm text-gray-600">{{ $peca->marca }} · {{ $peca->compatibilidade }}</p>
        <p class="mt-2 mb-1 font-display italic font-extrabold text-3xl text-red-700">{{ number_format($peca->preco, 2, ',', ' ') }} €</p>
        @if ($peca->stock === 0)
            <p class="mb-2 text-sm font-semibold text-red-700">Esgotado</p>
        @elseif ($peca->stock <= 3)
            <p class="mb-2 text-sm font-semibold text-red-700">Últimas {{ $peca->stock }} unidades</p>
        @endif
        <a href="{{ route('pecas.show', $peca) }}" class="mt-auto text-center rounded bg-red-600 text-white py-2 hover:bg-red-700">Ver detalhes</a>
    </div>
</article>
