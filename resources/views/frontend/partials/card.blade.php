@php
$stokClass = $p->stok == 0
? 'stok-out'
: ($p->stok < 10 ? 'stok-low' : 'stok-ok' );

    $stokText=$p->stok == 0
    ? 'Stok habis'
    : 'Stok: ' . $p->stok;
    @endphp

    <div class="hr-card product-card">

        <div class="thumb">
            <img
                src="{{ $p->gambar_url }}"
                alt="{{ $p->nama_produk }}"
                loading="lazy">

            <span class="badge badge-kat">
                {{ $p->kategori }}
            </span>
        </div>

        <div class="product-body">

            <h3 class="card-name">
                {{ $p->nama_produk }}
            </h3>

            <div class="harga fs-5">
                {{ $p->harga_rp }}
            </div>

            <div class="{{ $stokClass }} small mb-3">
                {{ $stokText }}
            </div>

            <a
                href="{{ route('produk.detail', $p->id_produk) }}"
                class="btn btn-hanover btn-detail">
                Lihat Detail
            </a>

        </div>
    </div>