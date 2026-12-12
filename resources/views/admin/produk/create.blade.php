@extends('layouts.admin')
@section('title', 'Tambah Produk')
@section('heading', 'Tambah Produk')

@section('content')
<div class="hr-card p-4">
    @if ($errors->any())
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-1"></i> Data belum bisa disimpan. Periksa kembali isian yang bertanda merah.</div>
    @endif
    <form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.produk._form')
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-hanover"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
