<nav x-data="{ aberto: false }" class="bg-gray-100 border-b-4 border-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 h-16">
            <a href="{{ route('pecas.index') }}" class="font-display italic uppercase font-extrabold text-2xl whitespace-nowrap">Loja de <span class="inline-block bg-red-600 text-white border-2 border-gray-900 rounded-lg px-2">Peças</span></a>

            <button type="button" @click="aberto = !aberto" class="xl:hidden nav-chip">Menu</button>

            <div class="hidden xl:flex items-center gap-2">
                @include('layouts.ligacoes')
            </div>
        </div>

        <div x-show="aberto" style="display: none" class="xl:hidden flex flex-col items-start gap-3 pb-4">
            @include('layouts.ligacoes')
        </div>
    </div>
</nav>
