<x-app-layout>
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="mb-6">Publicar peça</h1>
        <form method="POST" action="{{ route('vender.store') }}" enctype="multipart/form-data" class="space-y-4">
            @include('pecas._form')
        </form>
    </div>
</x-app-layout>
