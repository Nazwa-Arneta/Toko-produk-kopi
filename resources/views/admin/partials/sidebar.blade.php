@php $u = auth()->user(); @endphp
<div class="sb-profile">
    <img src="{{ $u->foto_url }}" alt="Foto {{ $u->nama }}">
    <div class="nama">{{ $u->nama }}</div>
    <div class="nim">NIM {{ config('toko.admin.nim') }} - {{ config('toko.admin.kelas') }}</div>
    <span class="role">Admin</span>
</div>
<nav class="sb-nav">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="{{ route('admin.aktivitas') }}" class="{{ request()->routeIs('admin.aktivitas') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Log Aktivitas</a>
    <a href="{{ route('beranda') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
</nav>
<form method="POST" action="{{ route('logout') }}" class="sb-logout">
    @csrf
    <button type="submit"><i class="bi bi-box-arrow-left"></i> Logout</button>
</form>
