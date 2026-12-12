@extends('layouts.frontend')
@section('title', 'Kontak')

@section('content')
<section class="section">
    <div class="container" style="max-width: 760px">
        <div class="section-title"><small>Kontak</small><h1 class="h2 mb-0">Hubungi Kami</h1></div>
        <div class="hr-card p-4">
            <ul class="list-unstyled mb-0 fs-6">
                <li class="d-flex gap-3 mb-3"><i class="bi bi-geo-alt fs-4 text-secondary"></i><div><strong>Alamat</strong><br>{{ config('toko.alamat') }}</div></li>
                <li class="d-flex gap-3 mb-3"><i class="bi bi-whatsapp fs-4 text-secondary"></i><div><strong>WhatsApp</strong><br>{{ config('toko.wa') }}</div></li>
                <li class="d-flex gap-3 mb-3"><i class="bi bi-instagram fs-4 text-secondary"></i><div><strong>Instagram</strong><br><a href="{{ config('toko.ig_link') }}" target="_blank" rel="noopener">{{ config('toko.ig') }}</a></div></li>
                <li class="d-flex gap-3"><i class="bi bi-clock fs-4 text-secondary"></i><div><strong>Jam Buka</strong><br>Setiap hari, {{ config('toko.jam') }}</div></li>
            </ul>
        </div>
        <p class="text-muted mt-3 mb-0">Untuk memesan, pilih produk di <a href="{{ route('katalog') }}">katalog</a> lalu tekan tombol pesan di halaman detail.</p>
    </div>
</section>
@endsection
