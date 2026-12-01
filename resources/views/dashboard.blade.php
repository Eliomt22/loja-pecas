<x-app-layout>
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold">Olá, {{ Auth::user()->name }}</h1>
        <p class="mt-2 text-gray-600">Sessão iniciada com sucesso.</p>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('pecas.index') }}" class="rounded bg-gray-900 text-white px-4 py-2">Ver peças</a>
            @if (Auth::user()->is_admin)
                <a href="{{ route('admin.pecas.create') }}" class="rounded bg-red-600 text-white px-4 py-2">Nova peça</a>
                <a href="{{ route('admin.categorias.create') }}" class="rounded bg-red-600 text-white px-4 py-2">Nova categoria</a>
            @endif
        </div>
    </div>
</x-app-layout>
