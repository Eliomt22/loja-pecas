<x-app-layout>
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1>Painel de administração</h1>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.pecas.create') }}" class="rounded bg-red-600 text-white px-4 py-2">Nova peça</a>
            <a href="{{ route('admin.categorias.create') }}" class="rounded bg-white px-4 py-2">Nova categoria</a>
        </div>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-5 mb-8">
        @foreach ([['Peças', $numPecas], ['Categorias', $numCategorias], ['Clientes', $numClientes], ['Compras', $numCompras], ['Receita', number_format($receita, 2, ',', ' ').' €']] as [$titulo, $valor])
            <div class="bg-white rounded-lg p-5">
                <p class="font-semibold">{{ $titulo }}</p>
                <p class="font-display italic font-extrabold text-4xl">{{ $valor }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="bg-white rounded-lg p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <h2 class="text-2xl">Stock baixo (até {{ $limite }})</h2>
                <a href="{{ route('admin.pecas.index', ['stock_baixo' => 1]) }}" class="rounded bg-white px-3 py-1 text-sm">Ver todas</a>
            </div>
            @forelse ($stockBaixo as $peca)
                <div class="flex justify-between gap-3 border-t-2 border-gray-900 py-2">
                    <a href="{{ route('admin.pecas.edit', $peca) }}" class="underline">{{ $peca->nome }}</a>
                    <span class="font-semibold {{ $peca->stock === 0 ? 'text-red-700' : '' }}">{{ $peca->stock === 0 ? 'Esgotado' : $peca->stock.' un.' }}</span>
                </div>
            @empty
                <p>Todas as peças têm stock suficiente.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-lg p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <h2 class="text-2xl">Últimas compras</h2>
                <a href="{{ route('admin.compras') }}" class="rounded bg-white px-3 py-1 text-sm">Ver todas</a>
            </div>
            @forelse ($ultimasCompras as $compra)
                <div class="flex flex-wrap justify-between gap-2 border-t-2 border-gray-900 py-2">
                    <span>{{ $compra->user?->name ?? 'Utilizador removido' }} · {{ $compra->nome_peca }}</span>
                    <span class="font-semibold">{{ number_format($compra->quantidade * $compra->preco_unitario, 2, ',', ' ') }} €</span>
                </div>
            @empty
                <p>Ainda não há compras.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
