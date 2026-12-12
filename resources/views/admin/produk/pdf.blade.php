<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Data Produk - Hanover Roasters</title>
<style>
    @page { margin: 90px 40px 120px 40px; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #1E1A16; }
    h1 { font-size: 17px; margin: 0 0 2px; text-align: center; }
    .sub { text-align: center; color: #6F6150; margin-bottom: 14px; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th { background: #2B2118; color: #F5F0E8; padding: 6px 5px; border: 1px solid #2B2118; text-align: left; }
    table.data td { border: 1px solid #CFC2AB; padding: 5px; vertical-align: middle; }
    table.data tr:nth-child(even) td { background: #FAF6EE; }
    img.foto { width: 46px; height: 34px; }
    .r { text-align: right; } .c { text-align: center; }
    footer { position: fixed; left: 0; right: 0; bottom: -90px; height: 90px; font-size: 9.5px; }
    footer table { width: 100%; }
    .ttd { text-align: center; width: 190px; }
    .ttd .garis { margin-top: 38px; border-top: 1px solid #1E1A16; padding-top: 2px; }
</style>
</head>
<body>
<footer>
    <table>
        <tr>
            <td style="vertical-align: bottom">
                Dicetak pada: {{ $dicetak }}<br>
                Dibuat oleh: {{ config('toko.admin.nama') }} - {{ config('toko.admin.nim') }} - {{ config('toko.admin.kelas') }}
            </td>
            <td class="ttd">
                Admin,
                <div class="garis">{{ config('toko.admin.nama') }}</div>
            </td>
        </tr>
    </table>
</footer>

<h1>Laporan Data Produk - Hanover Roasters</h1>
<div class="sub">{{ config('toko.alamat') }} | WA {{ config('toko.wa') }} | Total {{ $produk->count() }} produk</div>

<table class="data">
    <thead>
        <tr>
            <th class="c" style="width:26px">No</th>
            <th style="width:56px">Foto</th>
            <th style="width:48px">ID Produk</th>
            <th>Nama Produk</th>
            <th style="width:60px">Kategori</th>
            <th class="r" style="width:70px">Harga</th>
            <th class="c" style="width:36px">Stok</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produk as $p)
            <tr>
                <td class="c">{{ $loop->iteration }}</td>
                <td>@if ($p->gambar_data)<img class="foto" src="{{ $p->gambar_data }}" alt="">@endif</td>
                <td class="c">{{ $p->id_produk }}</td>
                <td>{{ $p->nama_produk }}</td>
                <td>{{ $p->kategori }}</td>
                <td class="r">{{ $p->harga_rp }}</td>
                <td class="c">{{ $p->stok }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>
