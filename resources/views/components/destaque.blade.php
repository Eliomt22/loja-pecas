@if ($destaque)
    <a href="{{ route('pecas.show', $destaque) }}" class="destaque block mb-10 bg-red-600 text-white p-6 sm:p-8 hover:bg-red-700">
        <span class="inline-block bg-gray-900 rounded-md px-3 py-1 text-xs font-semibold uppercase tracking-wide">Peça em destaque</span>
        <div class="mt-2 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">{{ $destaque->nome }}</h2>
                <p>{{ $destaque->marca }} · {{ $destaque->categoria->nome }}</p>
            </div>
            <p class="font-display italic font-extrabold text-3xl bg-gray-200 text-gray-900 border-2 border-gray-900 rounded-xl px-4 py-2">{{ number_format($destaque->preco, 2, ',', ' ') }} €</p>
        </div>
    </a>
@endif
