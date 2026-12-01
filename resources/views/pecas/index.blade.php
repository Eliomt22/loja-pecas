<x-app-layout>
    <x-destaque />

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold">Peças</h1>
        @if (auth()->user()?->is_admin)
            <a href="{{ route('admin.pecas.create') }}" class="rounded bg-red-600 text-white px-4 py-2">Nova peça</a>
        @endif
    </div>

    <form method="GET" action="{{ route('pecas.index') }}" class="flex flex-wrap items-center gap-3 mb-4">
        <label for="categoria">Categoria</label>
        <select id="categoria" name="categoria" class="rounded border-gray-300">
            <option value="">Todas</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(request('categoria') == $categoria->id)>{{ $categoria->nome }}</option>
            @endforeach
        </select>
        <input type="hidden" name="ordenar" value="{{ $ordenar }}">
        <input type="hidden" name="direcao" value="{{ $direcao }}">
        <button type="submit" class="rounded bg-gray-900 text-white px-4 py-2">Pesquisar</button>
    </form>

    <div class="flex flex-wrap gap-2 mb-6">
        @foreach ([['nome', 'asc', 'Nome A-Z'], ['nome', 'desc', 'Nome Z-A'], ['preco', 'asc', 'Preço ascendente'], ['preco', 'desc', 'Preço descendente']] as [$campo, $sentido, $texto])
            <a href="{{ route('pecas.index', ['categoria' => request('categoria'), 'ordenar' => $campo, 'direcao' => $sentido]) }}"
                class="rounded border px-3 py-1 text-sm {{ $ordenar === $campo && $direcao === $sentido ? 'bg-gray-900 text-white' : 'bg-white' }}">{{ $texto }}</a>
        @endforeach
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($pecas as $peca)
            <x-cartao-peca :peca="$peca" />
        @empty
            <p>Não foram encontradas peças.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $pecas->links() }}</div>
</x-app-layout>
