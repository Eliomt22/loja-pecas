<x-app-layout>
    <x-destaque />

    <div class="mb-8">
        <h1 class="text-3xl font-bold">{{ $categoria->nome }}</h1>
        <p class="mt-2 text-gray-600">{{ $categoria->descricao }}</p>

        @if (auth()->user()?->is_admin)
            <div class="mt-4 flex gap-3">
                <a href="{{ route('admin.categorias.edit', $categoria) }}" class="rounded bg-gray-900 text-white px-4 py-2">Editar</a>
                <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}" onsubmit="return confirm('Eliminar esta categoria?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded bg-red-600 text-white px-4 py-2">Eliminar</button>
                </form>
            </div>
        @endif
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($pecas as $peca)
            <x-cartao-peca :peca="$peca" />
        @empty
            <p>Esta categoria ainda não tem peças.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $pecas->links() }}</div>
</x-app-layout>
