<nav x-data="{ aberto: false }" class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('pecas.index') }}" class="text-xl font-bold">Loja de Peças</a>

            <button type="button" @click="aberto = !aberto" class="md:hidden border border-gray-600 rounded px-3 py-1">Menu</button>

            <div class="hidden md:flex items-center gap-6">
                @include('layouts.ligacoes')
            </div>
        </div>

        <div x-show="aberto" style="display: none" class="md:hidden flex flex-col items-start gap-3 pb-4">
            @include('layouts.ligacoes')
        </div>
    </div>
</nav>
