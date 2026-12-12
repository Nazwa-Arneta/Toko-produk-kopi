@extends('layouts.frontend')
@section('title', $produk->nama_produk)

@section('content')
<section class="section pb-0">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('katalog') }}">Katalog</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $produk->nama_produk }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5">
            <div class="col-lg-6">
                <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="detail-img">
            </div>
            <div class="col-lg-6">
                <span class="badge badge-kat mb-2">{{ $produk->kategori }}</span>
                <h1 class="h2">{{ $produk->nama_produk }}</h1>
                <div class="harga detail-harga mb-1">{{ $produk->harga_rp }}</div>
                @if ($produk->stok == 0)
                    <p class="stok-out">Stok habis</p>
                @elseif ($produk->stok < 10)
                    <p class="stok-low">Stok tinggal {{ $produk->stok }}</p>
                @else
                    <p class="stok-ok">Stok tersedia: {{ $produk->stok }}</p>
                @endif

                <div class="hr-card p-3 mb-4">
                    <h2 class="h6 mb-3">Deskripsi Produk</h2>
                    @php $spec = $produk->deskripsi_terstruktur; @endphp
                    @if ($spec)
                        <dl class="spec mb-0">
                            @foreach ($spec as $label => $isi)
                                <dt>{{ $label }}</dt>
                                <dd>{{ $isi }}</dd>
                            @endforeach
                        </dl>
                    @else
                        <p class="mb-0">{!! nl2br(e($produk->deskripsi ?: 'Belum ada deskripsi.')) !!}</p>
                    @endif
                </div>

                <div class="d-flex flex-wrap gap-2">
                    @if ($produk->stok > 0)
                        <a href="{{ $produk->link_whatsapp }}" target="_blank" rel="noopener" class="btn btn-wa btn-lg"><i class="bi bi-whatsapp me-1"></i> Pesan via WhatsApp</a>
                    @else
                        <button class="btn btn-secondary btn-lg" disabled>Stok Habis</button>
                    @endif
                    <a href="{{ config('toko.ig_link') }}" target="_blank" rel="noopener" class="btn btn-outline-hanover btn-lg"><i class="bi bi-instagram me-1"></i> Tanya via Instagram</a>
                    <a href="{{ route('katalog') }}" class="btn btn-outline-secondary btn-lg">&lt; Kembali</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title"><h2 class="h3 mb-0">Produk Lainnya</h2></div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($lainnya as $p)
                <div class="col">@include('frontend.partials.card', ['p' => $p])</div>
            @endforeach
        </div>
    </div>
</section>
@endsection
