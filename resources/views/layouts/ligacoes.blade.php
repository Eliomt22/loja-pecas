<a href="{{ route('pecas.index') }}" class="hover:text-red-400">Peças</a>
<a href="{{ route('categorias.index') }}" class="hover:text-red-400">Categorias</a>
<a href="{{ route('contactos') }}" class="hover:text-red-400">Contactos</a>

@guest
    <a href="{{ route('login') }}" class="hover:text-red-400">Entrar</a>
    <a href="{{ route('register') }}" class="rounded bg-red-600 px-3 py-1 hover:bg-red-700">Registar</a>
@else
    @if (! Auth::user()->is_admin)
        <a href="{{ route('compras.index') }}" class="hover:text-red-400">As minhas compras</a>
    @endif
    <a href="{{ route('profile.edit') }}" class="font-semibold hover:text-red-400">{{ Auth::user()->name }}</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="rounded bg-red-600 px-3 py-1 hover:bg-red-700">Sair</button>
    </form>
@endguest
