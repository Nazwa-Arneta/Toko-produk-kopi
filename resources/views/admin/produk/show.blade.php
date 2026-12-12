@extends('layouts.admin')
@section('title', 'Detail Produk')
@section('heading', 'Detail Produk')

@section('content')
<div class="hr-card p-4">
    <div class="row g-4">
        <div class="col-md-4">
            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="img-fluid rounded border">
        </div>
        <div class="col-md-8">
            <table class="table table-borderless mb-3">
                <tr><th style="width:160px">ID Produk</th><td>{{ $produk->id_produk }}</td></tr>
                <tr><th>Nama Produk</th><td>{{ $produk->nama_produk }}</td></tr>
                <tr><th>Kategori</th><td><span class="badge badge-kat">{{ $produk->kategori }}</span></td></tr>
                <tr><th>Harga</th><td class="harga">{{ $produk->harga_rp }}</td></tr>
                <tr><th>Stok</th><td>{{ $produk->stok }}</td></tr>
                <tr><th>Dibuat</th><td>{{ $produk->created_at?->format('d-m-Y H:i') }}</td></tr>
                <tr><th>Diperbarui</th><td>{{ $produk->updated_at?->format('d-m-Y H:i') }}</td></tr>
                <tr><th class="align-top">Deskripsi</th><td>{!! nl2br(e($produk->deskripsi ?: '-')) !!}</td></tr>
            </table>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.produk.edit', $produk->id_produk) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
