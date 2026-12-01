@if ($destaque)
    <a href="{{ route('pecas.show', $destaque) }}" class="block mb-8 rounded-lg bg-red-600 text-white p-6 hover:bg-red-700">
        <span class="text-xs font-semibold uppercase tracking-wide">Peça em destaque</span>
        <div class="mt-2 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">{{ $destaque->nome }}</h2>
                <p>{{ $destaque->marca }} · {{ $destaque->categoria->nome }}</p>
            </div>
            <p class="text-2xl font-bold">{{ number_format($destaque->preco, 2, ',', ' ') }} €</p>
        </div>
    </a>
@endif
