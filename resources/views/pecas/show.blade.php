<x-app-layout>
    <x-destaque />

    <div class="bg-white rounded-lg shadow p-6 grid gap-8 md:grid-cols-2">
        @if ($peca->imagem_url)
            <img src="{{ $peca->imagem_url }}" alt="{{ $peca->nome }}" class="w-full rounded object-contain">
        @else
            <div class="min-h-64 flex items-center justify-center rounded bg-gray-200 text-gray-500">Sem imagem</div>
        @endif

        <div>
            <h1 class="text-3xl font-bold">{{ $peca->nome }}</h1>
            <a href="{{ route('categorias.show', $peca->categoria) }}" class="text-red-600 underline">{{ $peca->categoria->nome }}</a>
            <p class="text-sm">Vendido por {{ $peca->user?->name ?? 'Loja de Peças' }}</p>
            <p class="mt-4 text-3xl font-bold">{{ number_format($peca->preco, 2, ',', ' ') }} €</p>

            <dl class="mt-4 space-y-1">
                <div><dt class="inline font-semibold">Referência:</dt> <dd class="inline">{{ $peca->referencia }}</dd></div>
                <div><dt class="inline font-semibold">Marca:</dt> <dd class="inline">{{ $peca->marca }}</dd></div>
                <div><dt class="inline font-semibold">Compatibilidade:</dt> <dd class="inline">{{ $peca->compatibilidade }}</dd></div>
                <div><dt class="inline font-semibold">Stock:</dt> <dd class="inline">{{ $peca->stock }}</dd></div>
            </dl>

            <p class="mt-4">{{ $peca->descricao }}</p>

            @guest
                <a href="{{ route('login') }}" class="mt-6 inline-block rounded bg-red-600 text-white px-4 py-2">Entrar para comprar</a>
            @else
                @if (! auth()->user()->is_admin && $peca->user_id === auth()->id())
                    <p class="mt-6 font-semibold">Esta peça é sua.</p>
                @elseif (! auth()->user()->is_admin)
                    @if ($peca->stock > 0)
                        <form method="POST" action="{{ route('compras.store', $peca) }}" class="mt-6 flex flex-wrap items-center gap-3">
                            @csrf
                            <label for="quantidade">Quantidade</label>
                            <input id="quantidade" name="quantidade" type="number" min="1" max="{{ $peca->stock }}" value="1" class="w-24 rounded border-gray-300">
                            <button type="submit" class="rounded bg-red-600 text-white px-4 py-2">Comprar</button>
                        </form>
                        @error('quantidade')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    @else
                        <p class="mt-6 font-semibold text-red-600">Esgotado</p>
                    @endif
                @endif
            @endguest

            @if (auth()->user()?->is_admin)
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('admin.pecas.edit', $peca) }}" class="rounded bg-gray-900 text-white px-4 py-2">Editar</a>
                    <form method="POST" action="{{ route('admin.pecas.destroy', $peca) }}" onsubmit="return confirm('Eliminar esta peça?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded bg-red-600 text-white px-4 py-2">Eliminar</button>
                    </form>
                </div>
            @endif

            @if (auth()->id() && ! auth()->user()->is_admin && $peca->user_id === auth()->id())
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('vender.edit', $peca) }}" class="rounded bg-gray-900 text-white px-4 py-2">Editar</a>
                    <form method="POST" action="{{ route('vender.destroy', $peca) }}" onsubmit="return confirm('Eliminar esta peça?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded bg-red-600 text-white px-4 py-2">Eliminar</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    @if ($relacionadas->isNotEmpty())
        <h2 class="mt-12 mb-6 text-3xl">Mais em {{ $peca->categoria->nome }}</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($relacionadas as $relacionada)
                <x-cartao-peca :peca="$relacionada" />
            @endforeach
        </div>
    @endif
</x-app-layout>
