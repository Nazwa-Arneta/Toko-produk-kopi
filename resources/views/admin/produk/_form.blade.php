@php
    $isEdit = isset($produk);
    $templateDeskripsi = "Asal: \nKarakter Rasa: \nCocok Untuk: \nLevel Sangrai: \nProses: ";
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="nama_produk" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
        <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
               class="form-control @error('nama_produk') is-invalid @enderror" placeholder="Contoh: Aceh Gayo Arabica - 250gr">
        @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach (\App\Models\Produk::KATEGORI as $k)
                <option value="{{ $k }}" @selected(old('kategori', $produk->kategori ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="harga" name="harga" min="1" step="1" value="{{ old('harga', $produk->harga ?? '') }}"
               class="form-control @error('harga') is-invalid @enderror" placeholder="85000">
        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
        <input type="number" id="stok" name="stok" min="0" step="1" value="{{ old('stok', $produk->stok ?? '') }}"
               class="form-control @error('stok') is-invalid @enderror" placeholder="20">
        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="6" class="form-control @error('deskripsi') is-invalid @enderror"
                  placeholder="{{ $templateDeskripsi }}">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
        <div class="form-text">Format per baris "Label: isi" (Asal, Karakter Rasa, Cocok Untuk, Level Sangrai, Proses).</div>
        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label fw-semibold">Gambar @unless($isEdit)<span class="text-danger">*</span>@endunless</label>
        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Format JPG/PNG, maksimal 2MB.@if($isEdit) Kosongkan jika tidak ingin mengganti gambar.@endif</div>
        <div class="mt-2">
            @if ($isEdit)
                <img id="previewGambar" src="{{ $produk->gambar_url }}" alt="Gambar saat ini" class="preview-img">
            @else
                <img id="previewGambar" src="" alt="Pratinjau" class="preview-img d-none">
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('gambar').addEventListener('change', function () {
    const img = document.getElementById('previewGambar');
    const f = this.files[0];
    if (f) { img.src = URL.createObjectURL(f); img.classList.remove('d-none'); }
});
</script>
@endpush
