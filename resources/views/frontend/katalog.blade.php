@extends('layouts.frontend')
@section('title', 'Katalog')

@section('content')
<section class="section pb-0">
    <div class="container">
        <div class="section-title">
            <small>Katalog</small>
            <h1 class="h2 mb-0">Semua Biji Kopi</h1>
        </div>

        <form method="GET" action="{{ route('katalog') }}" class="row g-2 mb-3">
            @if ($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
            <div class="col-12 col-md-8 col-lg-6">
                <div class="input-group">
                    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama biji kopi...">
                    <button class="btn btn-hanover" type="submit"><i class="bi bi-search"></i> Cari</button>
                </div>
            </div>
        </form>

        <div class="d-flex flex-wrap gap-2 mb-4">
            @php $qs = $q !== '' ? ['q' => $q] : []; @endphp
            <a href="{{ route('katalog', $qs) }}" class="btn btn-outline-hanover filter-pill {{ $kategori ? '' : 'active' }}">Semua</a>
            @foreach (\App\Models\Produk::KATEGORI as $k)
                <a href="{{ route('katalog', $qs + ['kategori' => $k]) }}" class="btn btn-outline-hanover filter-pill {{ $kategori === $k ? 'active' : '' }}">{{ $k }}</a>
            @endforeach
        </div>

        <p class="text-muted mb-3">Menampilkan {{ $produk->count() }} produk</p>

        @if ($produk->isEmpty())
            <div class="hr-card p-5 text-center">
                <p class="mb-3">Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
                <a href="{{ route('katalog') }}" class="btn btn-hanover">Tampilkan Semua</a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach ($produk as $p)
                    <div class="col">@include('frontend.partials.card', ['p' => $p])</div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
