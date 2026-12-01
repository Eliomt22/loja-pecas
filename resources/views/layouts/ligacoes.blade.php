<a href="{{ route('pecas.index') }}" class="nav-chip {{ request()->routeIs('pecas.*') ? 'nav-chip-red' : '' }}">Peças</a>
<a href="{{ route('categorias.index') }}" class="nav-chip {{ request()->routeIs('categorias.*') ? 'nav-chip-red' : '' }}">Categorias</a>
<a href="{{ route('contactos') }}" class="nav-chip {{ request()->routeIs('contactos') ? 'nav-chip-red' : '' }}">Contactos</a>

@guest
    <a href="{{ route('login') }}" class="nav-chip">Entrar</a>
    <a href="{{ route('register') }}" class="nav-chip nav-chip-red">Registar</a>
@else
    @if (! Auth::user()->is_admin)
        <a href="{{ route('compras.index') }}" class="nav-chip">As minhas compras</a>
    @endif
    <a href="{{ route('profile.edit') }}" class="nav-chip">{{ Auth::user()->name }}</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-chip nav-chip-red">Sair</button>
    </form>
@endguest
