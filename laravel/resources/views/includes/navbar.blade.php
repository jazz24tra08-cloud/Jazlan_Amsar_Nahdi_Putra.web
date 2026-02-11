<nav style="background:#333; padding:10px;">
    <a href="{{ route('dashboard') }}" style="color:white; margin-right:15px;">
        Dashboard
    </a>

    <a href="/barang" style="color:white; margin-right:15px;">
        Barang
    </a>

    <a href="/pelanggan" style="color:white; margin-right:15px;">
        Pelanggan
    </a>

    <a href="/penjualan" style="color:white; margin-right:15px;">
        Penjualan
    </a>

        <span style="color:white; float:right;">
        {{ auth()->user()->name }}
        |
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </span>
</nav>
