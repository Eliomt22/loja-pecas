<x-app-layout>
    <div class="max-w-xl mx-auto bg-white rounded-lg p-8 text-center">
        <p class="font-display italic font-extrabold text-7xl text-red-700">429</p>
        <h1 class="mt-2 mb-4">Demasiados pedidos</h1>
        <p class="mb-6">Fez demasiados pedidos seguidos. Aguarde um momento e tente novamente.</p>
        <a href="{{ route('pecas.index') }}" class="rounded bg-red-600 text-white px-4 py-2">Voltar às peças</a>
    </div>
</x-app-layout>
