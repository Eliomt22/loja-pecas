<x-app-layout>
    <x-destaque />

    <div class="grid gap-8 md:grid-cols-2">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold mb-4">Contactos</h1>
            <p>Loja de Peças (dados de exemplo)</p>
            <p>Funchal, Madeira</p>
            <p>Telefone: +351 000 000 000</p>
            <p>Email: contacto@example.com</p>
            <p class="mt-4">Horário: segunda a sexta, das 9h00 às 18h00.</p>
        </div>

        <form method="POST" action="{{ route('contactos.enviar') }}" class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf
            <h2 class="text-xl font-semibold">Enviar mensagem</h2>
            <x-campo nome="nome" rotulo="Nome" />
            <x-campo nome="email" rotulo="Email" tipo="email" />
            <x-campo nome="mensagem" rotulo="Mensagem" tipo="textarea" />
            <button type="submit" class="rounded bg-red-600 text-white px-6 py-2">Enviar</button>
        </form>
    </div>
</x-app-layout>
