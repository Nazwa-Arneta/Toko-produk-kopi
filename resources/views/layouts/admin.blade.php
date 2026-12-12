<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') - Hanover Roasters</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/hanover.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
@php $u = auth()->user(); @endphp

{{-- Sidebar desktop --}}
<aside class="admin-sidebar admin-sidebar-fixed">
    @include('admin.partials.sidebar')
</aside>

{{-- Sidebar mobile (offcanvas) --}}
<div class="offcanvas offcanvas-start admin-sidebar p-0" tabindex="-1" id="sidebarMobile" style="--bs-offcanvas-width: 270px; background: var(--hr-dark)">
    @include('admin.partials.sidebar')
</div>

<div class="admin-main">
    <div class="admin-topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-hanover d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-label="Buka menu"><i class="bi bi-list"></i></button>
            <h1 class="h5 mb-0">@yield('heading')</h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="d-none d-sm-inline small text-muted">{{ $u->nama }}</span>
            <img src="{{ $u->foto_url }}" alt="Foto {{ $u->nama }}" width="36" height="36" class="rounded-circle" style="object-fit:cover">
        </div>
    </div>

    <div class="admin-content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    // Bahasa Indonesia untuk DataTables
    window.DT_ID = {
        search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data', infoEmpty: 'Tidak ada data',
        infoFiltered: '(disaring dari _MAX_ total data)', zeroRecords: 'Data tidak ditemukan',
        emptyTable: 'Belum ada data',
        paginate: { first: 'Awal', last: 'Akhir', next: 'Next', previous: 'Previous' }
    };
</script>
@stack('scripts')
</body>
</html>
