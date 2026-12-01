<x-app-layout>
    <x-destaque />

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold">Categorias</h1>
        @if (auth()->user()?->is_admin)
            <a href="{{ route('admin.categorias.create') }}" class="rounded bg-red-600 text-white px-4 py-2">Nova categoria</a>
        @endif
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($categorias as $categoria)
            <a href="{{ route('categorias.show', $categoria) }}" class="block bg-white rounded-lg shadow p-6 hover:shadow-lg">
                <h2 class="text-xl font-semibold">{{ $categoria->nome }}</h2>
                <p class="mt-2 text-gray-600">{{ $categoria->descricao }}</p>
                <p class="mt-4 text-sm font-medium">Peças: {{ $categoria->pecas_count }}</p>
            </a>
        @empty
            <p>Ainda não existem categorias.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $categorias->links() }}</div>
</x-app-layout>
