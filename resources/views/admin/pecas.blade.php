<x-app-layout>
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1>Gerir peças</h1>
        <a href="{{ route('admin.pecas.create') }}" class="rounded bg-red-600 text-white px-4 py-2">Nova peça</a>
    </div>

    <form method="GET" action="{{ route('admin.pecas.index') }}" class="bg-white rounded-lg p-4 mb-6 flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-48">
            <label for="pesquisa" class="block font-medium">Pesquisar</label>
            <input id="pesquisa" name="pesquisa" type="search" value="{{ $pesquisa }}" placeholder="Nome, referência ou marca" class="mt-1 w-full">
        </div>
        <label class="flex items-center gap-2 pb-2">
            <input type="checkbox" name="stock_baixo" value="1" @checked($stockBaixo) class="rounded border-gray-900 text-red-600">
            Stock baixo (até {{ $limite }})
        </label>
        <button type="submit" class="rounded bg-red-600 text-white px-4 py-2">Pesquisar</button>
        <a href="{{ route('admin.pecas.index') }}" class="rounded bg-white px-4 py-2">Limpar</a>
    </form>

    <div class="bg-white rounded-lg overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr><th>Referência</th><th>Nome</th><th>Categoria</th><th>Vendedor</th><th>Preço</th><th>Stock</th><th>Ações</th></tr>
            </thead>
            <tbody>
                @forelse ($pecas as $peca)
                    <tr>
                        <td>{{ $peca->referencia }}</td>
                        <td><a href="{{ route('pecas.show', $peca) }}" class="underline">{{ $peca->nome }}</a></td>
                        <td>{{ $peca->categoria->nome }}</td>
                        <td>{{ $peca->user?->name ?? 'Loja' }}</td>
                        <td>{{ number_format($peca->preco, 2, ',', ' ') }} €</td>
                        <td class="font-semibold {{ $peca->stock <= $limite ? 'text-red-700' : '' }}">{{ $peca->stock }}</td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.pecas.edit', $peca) }}" class="rounded bg-white px-3 py-1 text-sm">Editar</a>
                                <form method="POST" action="{{ route('admin.pecas.destroy', $peca) }}" onsubmit="return confirm('Eliminar esta peça?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded bg-red-600 text-white px-3 py-1 text-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Não foram encontradas peças.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">{{ $pecas->links() }}</div>
</x-app-layout>
