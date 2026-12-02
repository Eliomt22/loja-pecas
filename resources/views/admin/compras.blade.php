<x-app-layout>
    <h1 class="mb-6">Compras dos clientes</h1>

    <div class="bg-white rounded-lg overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr><th>Data</th><th>Cliente</th><th>Peça</th><th>Quantidade</th><th>Total</th></tr>
            </thead>
            <tbody>
                @forelse ($compras as $compra)
                    <tr>
                        <td>{{ $compra->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $compra->user?->name ?? 'Utilizador removido' }}</td>
                        <td>{{ $compra->nome_peca }}</td>
                        <td>{{ $compra->quantidade }}</td>
                        <td class="font-semibold">{{ number_format($compra->quantidade * $compra->preco_unitario, 2, ',', ' ') }} €</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Ainda não há compras.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">{{ $compras->links() }}</div>
</x-app-layout>
