@extends('layouts.admin')
@section('title', 'Data Produk')
@section('heading', 'Data Produk')

@section('content')
<div class="hr-card p-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Daftar Produk</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.produk.export-pdf') }}" class="btn btn-outline-hanover"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
            <a href="{{ route('admin.produk.create') }}" class="btn btn-hanover"><i class="bi bi-plus-lg me-1"></i> Tambah Produk</a>
        </div>
    </div>

    <div class="table-responsive">
        <table id="tabelProduk" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>Foto</th><th>ID Produk</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produk as $p)
                    <tr>
                        <td><img src="{{ $p->gambar_url }}" alt="{{ $p->nama_produk }}" class="thumb-sm"></td>
                        <td>{{ $p->id_produk }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td><span class="badge badge-kat">{{ $p->kategori }}</span></td>
                        <td data-order="{{ $p->harga }}" class="text-nowrap">{{ $p->harga_rp }}</td>
                        <td>{{ $p->stok }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.produk.show', $p->id_produk) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i> Detail</a>
                            <a href="{{ route('admin.produk.edit', $p->id_produk) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('admin.produk.destroy', $p->id_produk) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm({{ Js::from('Yakin mau hapus ' . $p->nama_produk . '?') }})">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#tabelProduk').DataTable({
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        pagingType: 'simple_numbers',   // Previous 1 2 3 Next
        order: [[1, 'asc']],
        columnDefs: [{ orderable: false, targets: [0, 6] }],
        language: window.DT_ID
    });
});
</script>
@endpush
