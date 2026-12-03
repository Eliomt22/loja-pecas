<a href="{{ route('pecas.index') }}" class="nav-chip {{ request()->routeIs('pecas.*') ? 'nav-chip-red' : '' }}">Peças</a>
<a href="{{ route('categorias.index') }}" class="nav-chip {{ request()->routeIs('categorias.*') ? 'nav-chip-red' : '' }}">Categorias</a>
<a href="{{ route('contactos') }}" class="nav-chip {{ request()->routeIs('contactos') ? 'nav-chip-red' : '' }}">Contactos</a>

@guest
    <a href="{{ route('login') }}" class="nav-chip">Entrar</a>
    <a href="{{ route('register') }}" class="nav-chip nav-chip-red">Registar</a>
@else
    @if (Auth::user()->is_admin)
        <a href="{{ route('admin.painel') }}" class="nav-chip {{ request()->routeIs('admin.painel') ? 'nav-chip-red' : '' }}">Painel</a>
        <a href="{{ route('admin.pecas.index') }}" class="nav-chip {{ request()->routeIs('admin.pecas.*') ? 'nav-chip-red' : '' }}">Gerir peças</a>
        <a href="{{ route('admin.compras') }}" class="nav-chip {{ request()->routeIs('admin.compras') ? 'nav-chip-red' : '' }}">Compras</a>
    @else
        <a href="{{ route('vender.index') }}" class="nav-chip {{ request()->routeIs('vender.*') ? 'nav-chip-red' : '' }}">Vender</a>
        <a href="{{ route('compras.index') }}" class="nav-chip {{ request()->routeIs('compras.*') ? 'nav-chip-red' : '' }}">Compras</a>
    @endif
    <a href="{{ route('profile.edit') }}" class="nav-chip">{{ Auth::user()->name }}</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-chip nav-chip-red">Sair</button>
    </form>
@endguest
