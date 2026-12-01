<x-app-layout>
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-6">Editar peça</h1>
        <form method="POST" action="{{ route('admin.pecas.update', $peca) }}" enctype="multipart/form-data" class="space-y-4">
            @method('PUT')
            @include('pecas._form')
        </form>
    </div>
</x-app-layout>
