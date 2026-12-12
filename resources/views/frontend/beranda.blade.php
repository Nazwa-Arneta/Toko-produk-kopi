@extends('layouts.frontend')
@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <p class="eyebrow mb-2">Toko Biji Kopi Single Origin Indonesia</p>
        <h1 class="mb-3">{{ config('toko.tagline') }}</h1>
        <p class="lead mb-4">Biji kopi pilihan dari petani Nusantara, disangrai segar dan siap diseduh di rumah Anda.</p>
        <a href="{{ route('katalog') }}" class="btn btn-hanover btn-lg px-4">Lihat Katalog</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <small>Pilihan Kami</small>
            <h2 class="mb-0">Produk Unggulan</h2>
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4">
            @foreach ($unggulan as $p)
                <div class="col">@include('frontend.partials.card', ['p' => $p])</div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('katalog') }}" class="btn btn-outline-hanover px-4">Lihat Semua Produk &rarr;</a>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="section-title text-center">
            <small>Kenapa Hanover</small>
            <h2 class="mb-0">Keunggulan Kami</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><div class="hr-card nilai-box h-100">
                <span class="ikon"><i class="bi bi-fire"></i></span>
                <h3 class="h5">Fresh Roast</h3>
                <p class="mb-0">Disangrai dalam jumlah kecil dan dikemas segar, supaya aroma dan rasa tetap maksimal.</p>
            </div></div>
            <div class="col-md-4"><div class="hr-card nilai-box h-100">
                <span class="ikon"><i class="bi bi-flower1"></i></span>
                <h3 class="h5">Langsung dari Petani</h3>
                <p class="mb-0">Biji kopi dibeli langsung dari petani lokal dengan harga adil dan asal yang jelas.</p>
            </div></div>
            <div class="col-md-4"><div class="hr-card nilai-box h-100">
                <span class="ikon"><i class="bi bi-truck"></i></span>
                <h3 class="h5">Pengiriman Cepat H+1</h3>
                <p class="mb-0">Pesanan diproses cepat dan dikirim agar sampai maksimal H+1 untuk area terdekat.</p>
            </div></div>
        </div>
    </div>
</section>
@endsection
