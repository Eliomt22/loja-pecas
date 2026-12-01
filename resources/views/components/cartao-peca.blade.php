@props(['peca'])

<article class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
    @if ($peca->imagem_url)
        <img src="{{ $peca->imagem_url }}" alt="{{ $peca->nome }}" class="h-44 w-full object-cover">
    @else
        <div class="h-44 flex items-center justify-center bg-gray-200 text-gray-500">Sem imagem</div>
    @endif

    <div class="p-4 flex flex-col flex-1">
        <h3 class="font-semibold text-lg">{{ $peca->nome }}</h3>
        <p class="text-sm text-gray-600">{{ $peca->marca }} · {{ $peca->compatibilidade }}</p>
        <p class="mt-2 text-xl font-bold">{{ number_format($peca->preco, 2, ',', ' ') }} €</p>
        <a href="{{ route('pecas.show', $peca) }}" class="mt-4 text-center rounded bg-gray-900 text-white py-2 hover:bg-gray-700">Ver detalhes</a>
    </div>
</article>
