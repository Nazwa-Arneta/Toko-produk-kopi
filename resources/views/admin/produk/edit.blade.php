@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('heading', 'Edit Produk')

@section('content')
<div class="hr-card p-4">
    <p class="text-muted">ID Produk: <strong>{{ $produk->id_produk }}</strong></p>
    @if ($errors->any())
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-1"></i> Data belum bisa disimpan. Periksa kembali isian yang bertanda merah.</div>
    @endif
    <form method="POST" action="{{ route('admin.produk.update', $produk->id_produk) }}" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        @include('admin.produk._form')
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-hanover"><i class="bi bi-save me-1"></i> Perbarui</button>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
