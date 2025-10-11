<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand mt-3 mb-5">
            <a href=""><img src="{{ asset('img/logo/logo.jpg') }}" class="rounded" width="100" alt=""></a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href=""><img src="{{ asset('img/logo/logo.jpg') }}" class="rounded" width="50" alt=""></a>
        </div>
        <ul class="sidebar-menu">

            <li class="menu-header">Dashboard</li>
            @if (auth()->user()->type == 1)
            <li class="{{ Request::is('home*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('home') }}"><i class="fas fa-fire"></i><span>Dashboard</span></a>
            </li>
            @endif
            @if (auth()->user()->type == 2)
            <li class="{{ Request::is('home*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('home.petugas') }}"><i class="fas fa-fire"></i><span>Dashboard</span></a>
            </li>
            @endif
            @if (auth()->user()->type == 1)
            <li class="menu-header">Loket</li>
            <li class="{{ Request::is('loket*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('loket.index') }}"><i class="fas fa-store-alt"></i><span>Loket</span></a>
            </li>
            <li class="{{ Request::is('admin*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('admin.index') }}"><i class="fas fa-users-cog"></i><span>Petugas Loket</span></a>
            </li>
            <li class="{{ Request::is('categori*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('categori.index') }}"><i class="fas fa-money-check-alt"></i><span>Produk Transaksi</span></a>
            </li>
            <li class="{{ Request::is('productpembayaran*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('productpembayaran.index') }}"><i class="fas fa-money-check-alt"></i><span>Produk Pembayaran</span></a>
            </li>
            @endif
            <li class="menu-header">Pelanggan</li>
            <li class="{{ Request::is('pelanggan*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('pelanggan.index') }}"><i class="fas fa-users"></i><span>Pelanggan</span></a>
            </li>
            <li class="menu-header">Transaksi</li>
            @if (auth()->user()->type == 2 && auth()->user()->is_last == "N")
            <li class="{{ Request::is('quick-transaction*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('quick-transaction.index') }}"><i class="fas fa-bolt text-warning"></i><span>Quick Transaction</span>
                    <span class="badge badge-success badge-pill ml-2">NEW</span>
                </a>
            </li>
            @endif
            @if (auth()->user()->type == 2 && auth()->user()->is_last == "N")
            <li class="{{ Request::is('transaction*') && !Request::is('quick-transaction*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('transaction.index') }}"><i class="fas fa-exchange-alt"></i><span>Transaksi Financial</span></a>
            </li>
            @endif
            @if (auth()->user()->type == 2 && auth()->user()->is_last == "N")
            <li class="{{ Request::is('pembayaran*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('transaction.pembayaran') }}"><i class="fas fa-credit-card"></i><span>Transaksi Pembayaran</span></a>
            </li>
            @endif
            @if (auth()->user()->type == 1 || 2)
            <li class="{{ Request::is('histori*') ? 'active' : '' }}">
                <a class="nav-link"
                    href="{{ route('transaction.histori') }}"><i class="fas fa-history"></i><span>Histori Transaksi</span></a>
            </li>
            @endif
        </ul>
    </aside>
</div>
