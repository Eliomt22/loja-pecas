<x-app-layout>
    <div class="max-w-xl mx-auto bg-white rounded-lg p-8 text-center">
        <p class="font-display italic font-extrabold text-7xl text-red-700">404</p>
        <h1 class="mt-2 mb-4">Página não encontrada</h1>
        <p class="mb-6">A página que procura não existe ou foi removida.</p>
        <a href="{{ route('pecas.index') }}" class="rounded bg-red-600 text-white px-4 py-2">Voltar às peças</a>
    </div>
</x-app-layout>
