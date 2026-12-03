<x-app-layout>
    <h1 class="mb-6">Olá, {{ Auth::user()->name }}</h1>

    <div class="grid gap-6 sm:grid-cols-2 mb-8">
        <div class="bg-white rounded-lg p-6">
            <p class="font-semibold">Compras efetuadas</p>
            <p class="font-display italic font-extrabold text-5xl">{{ $numCompras }}</p>
        </div>
        <div class="bg-white rounded-lg p-6">
            <p class="font-semibold">Total gasto</p>
            <p class="font-display italic font-extrabold text-5xl text-red-700">{{ number_format($totalGasto, 2, ',', ' ') }} €</p>
        </div>
    </div>

    <div class="bg-white rounded-lg p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <h2 class="text-2xl">Últimas compras</h2>
            <a href="{{ route('compras.index') }}" class="rounded bg-white px-4 py-2">Ver todas</a>
        </div>

        @forelse ($ultimas as $compra)
            <div class="flex flex-wrap justify-between gap-2 border-t-2 border-gray-900 py-3">
                <span class="font-semibold">{{ $compra->nome_peca }}</span>
                <span>{{ $compra->quantidade }} x {{ number_format($compra->preco_unitario, 2, ',', ' ') }} € · {{ $compra->created_at->format('d/m/Y') }}</span>
            </div>
        @empty
            <p>Ainda não fez nenhuma compra.</p>
        @endforelse
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('pecas.index') }}" class="rounded bg-red-600 text-white px-4 py-2">Ver peças</a>
        <a href="{{ route('vender.create') }}" class="rounded bg-white px-4 py-2">Publicar peça</a>
        <a href="{{ route('profile.edit') }}" class="rounded bg-white px-4 py-2">O meu perfil</a>
    </div>
</x-app-layout>
