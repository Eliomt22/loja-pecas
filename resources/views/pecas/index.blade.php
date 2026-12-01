<x-app-layout>
    <x-destaque />

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold">Peças</h1>
        @if (auth()->user()?->is_admin)
            <a href="{{ route('admin.pecas.create') }}" class="rounded bg-red-600 text-white px-4 py-2">Nova peça</a>
        @endif
    </div>

    <form method="GET" action="{{ route('pecas.index') }}" class="bg-white rounded-lg p-4 sm:p-5 mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="sm:col-span-2">
            <label for="pesquisa" class="block font-medium">Pesquisar</label>
            <input id="pesquisa" name="pesquisa" type="search" value="{{ $filtros['pesquisa'] }}" placeholder="Nome, referência ou modelo do carro" class="mt-1 w-full">
        </div>

        <div>
            <label for="categoria" class="block font-medium">Categoria</label>
            <select id="categoria" name="categoria" class="mt-1 w-full">
                <option value="">Todas</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected($filtros['categoria'] === $categoria->id)>{{ $categoria->nome }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="marca" class="block font-medium">Marca</label>
            <select id="marca" name="marca" class="mt-1 w-full">
                <option value="">Todas</option>
                @foreach ($marcas as $marca)
                    <option value="{{ $marca }}" @selected($filtros['marca'] === $marca)>{{ $marca }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="preco_min" class="block font-medium">Preço mínimo (€)</label>
            <input id="preco_min" name="preco_min" type="number" min="0" step="0.01" value="{{ $filtros['preco_min'] }}" class="mt-1 w-full">
        </div>

        <div>
            <label for="preco_max" class="block font-medium">Preço máximo (€)</label>
            <input id="preco_max" name="preco_max" type="number" min="0" step="0.01" value="{{ $filtros['preco_max'] }}" class="mt-1 w-full">
        </div>

        <label class="flex items-center gap-2 self-end pb-2">
            <input type="checkbox" name="em_stock" value="1" @checked($filtros['em_stock']) class="rounded border-gray-900 text-red-600">
            Apenas com stock
        </label>

        <div class="flex flex-wrap items-end gap-3">
            <input type="hidden" name="ordenar" value="{{ $ordenar }}">
            <input type="hidden" name="direcao" value="{{ $direcao }}">
            <button type="submit" class="rounded bg-red-600 text-white px-4 py-2">Pesquisar</button>
            <a href="{{ route('pecas.index') }}" class="rounded bg-white px-4 py-2">Limpar</a>
        </div>
    </form>

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="font-semibold">{{ $pecas->total() }} {{ $pecas->total() === 1 ? 'peça encontrada' : 'peças encontradas' }}</p>

        <div class="flex flex-wrap gap-2">
            @foreach ([['nome', 'asc', 'Nome A-Z'], ['nome', 'desc', 'Nome Z-A'], ['preco', 'asc', 'Preço ascendente'], ['preco', 'desc', 'Preço descendente']] as [$campo, $sentido, $texto])
                <a href="{{ route('pecas.index', array_merge($filtros, ['ordenar' => $campo, 'direcao' => $sentido])) }}"
                    class="rounded border px-3 py-1 text-sm {{ $ordenar === $campo && $direcao === $sentido ? 'bg-gray-900 text-white' : 'bg-white' }}">{{ $texto }}</a>
            @endforeach
        </div>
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
