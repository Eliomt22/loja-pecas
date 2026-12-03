<x-app-layout>
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1>As minhas peças</h1>
        <a href="{{ route('vender.create') }}" class="rounded bg-red-600 text-white px-4 py-2">Publicar peça</a>
    </div>

    <div class="bg-white rounded-lg overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr><th>Referência</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Stock</th><th>Ações</th></tr>
            </thead>
            <tbody>
                @forelse ($pecas as $peca)
                    <tr>
                        <td>{{ $peca->referencia }}</td>
                        <td><a href="{{ route('pecas.show', $peca) }}" class="underline">{{ $peca->nome }}</a></td>
                        <td>{{ $peca->categoria->nome }}</td>
                        <td>{{ number_format($peca->preco, 2, ',', ' ') }} €</td>
                        <td>{{ $peca->stock }}</td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('vender.edit', $peca) }}" class="rounded bg-white px-3 py-1 text-sm">Editar</a>
                                <form method="POST" action="{{ route('vender.destroy', $peca) }}" onsubmit="return confirm('Eliminar esta peça?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded bg-red-600 text-white px-3 py-1 text-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Ainda não publicou nenhuma peça.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">{{ $pecas->links() }}</div>
</x-app-layout>
