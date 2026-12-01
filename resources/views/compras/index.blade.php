<x-app-layout>
    <h1 class="text-2xl font-bold mb-6">As minhas compras</h1>

    <div class="space-y-4">
        @forelse ($compras as $compra)
            <div class="bg-white rounded-lg shadow p-4 flex flex-wrap justify-between gap-4">
                <div>
                    <h2 class="font-semibold">{{ $compra->nome_peca }}</h2>
                    <p class="text-sm text-gray-600">{{ $compra->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <p>{{ $compra->quantidade }} x {{ number_format($compra->preco_unitario, 2, ',', ' ') }} €</p>
                    <p class="font-bold">{{ number_format($compra->quantidade * $compra->preco_unitario, 2, ',', ' ') }} €</p>
                </div>
            </div>
        @empty
            <p>Ainda não fez nenhuma compra.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $compras->links() }}</div>
</x-app-layout>
