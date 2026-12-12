@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @php
        $kartu = [
            ['Total Produk', $stat['total_produk'], 'bi-box-seam'],
            ['Total Kategori', $stat['total_kategori'], 'bi-tags'],
            ['Stok Habis', $stat['stok_habis'], 'bi-x-octagon'],
            ['Stok Menipis (<10)', $stat['stok_menipis'], 'bi-exclamation-triangle'],
            ['Produk Baru Minggu Ini', $stat['baru_minggu'], 'bi-stars'],
        ];
    @endphp
    @foreach ($kartu as [$label, $angka, $ikon])
        <div class="col-6 col-md-4 col-xl">
            <div class="hr-card stat-card d-flex justify-content-between align-items-start">
                <div><div class="label">{{ $label }}</div><div class="angka mt-1">{{ $angka }}</div></div>
                <i class="bi {{ $ikon }} ikon"></i>
            </div>
        </div>
    @endforeach
</div>

<div class="hr-card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">5 Aktivitas Terbaru</h2>
        <a href="{{ route('admin.aktivitas') }}" class="btn btn-sm btn-outline-hanover">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Waktu</th><th>User</th><th>Aktivitas</th></tr></thead>
            <tbody>
                @forelse ($aktivitas as $a)
                    <tr><td class="text-nowrap">{{ $a->created_at->format('d-m-Y H:i:s') }}</td><td>{{ $a->user }}</td><td>{{ $a->aktivitas }}</td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">Belum ada aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
