@extends('layouts.frontend')
@section('title', 'Tentang Kami')

@section('content')
<section class="section">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6 order-lg-2">
                <img src="{{ asset('images/tentangkami.jpg') }}" alt="Biji kopi Hanover Roasters" class="detail-img">
            </div>
            <div class="col-lg-6">
                <div class="section-title mb-3"><small>Tentang Kami</small>
                    <h1 class="h2 mb-0">Cerita Hanover Roasters</h1>
                </div>
                <p>Hanover Roasters adalah toko biji kopi di Pasar Modern Bintaro 7, Bintaro. Kami fokus pada kopi <strong>single origin Indonesia</strong>: dari dataran tinggi Gayo, Toraja, Kintamani, hingga Flores dan Lampung.</p>
                <p>Setiap biji kami sangrai perlahan dalam jumlah kecil agar karakter asalnya tetap terjaga. Itulah arti tagline kami, <em>{{ config('toko.tagline') }}</em></p>
                <p class="mb-4">Kami bekerja langsung dengan petani lokal, sehingga Anda tahu dari mana kopi Anda berasal dan petani mendapatkan harga yang adil.</p>
                <a href="{{ route('katalog') }}" class="btn btn-hanover">Lihat Katalog</a>
            </div>
        </div>
    </div>
</section>
@endsection