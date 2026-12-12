<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function beranda()
    {
        $unggulan = Produk::whereIn('nama_produk', [
            'Aceh Gayo Arabica - 250gr',
            'House Blend Espresso - 250gr',
            'Toraja Sapan Arabica - 250gr',
            'Lampung Robusta - 250gr',
        ])->get()->sortBy(fn ($p) => array_search($p->nama_produk, [
            'Aceh Gayo Arabica - 250gr',
            'House Blend Espresso - 250gr',
            'Toraja Sapan Arabica - 250gr',
            'Lampung Robusta - 250gr',
        ]))->values();

        return view('frontend.beranda', compact('unggulan'));
    }

    public function katalog(Request $request)
    {
        $kategori = $request->query('kategori');
        $q = trim((string) $request->query('q'));

        $produk = Produk::query()
            ->when(in_array($kategori, Produk::KATEGORI, true), fn ($x) => $x->where('kategori', $kategori))
            ->when($q !== '', fn ($x) => $x->where('nama_produk', 'like', "%{$q}%"))
            ->orderBy('nama_produk')
            ->get();

        return view('frontend.katalog', [
            'produk'   => $produk,
            'kategori' => in_array($kategori, Produk::KATEGORI, true) ? $kategori : null,
            'q'        => $q,
        ]);
    }

    public function detail($id)
    {
        $produk = Produk::findOrFail($id);
        $lainnya = Produk::where('id_produk', '!=', $produk->id_produk)->inRandomOrder()->limit(3)->get();

        return view('frontend.detail', compact('produk', 'lainnya'));
    }

    public function tentang()
    {
        return view('frontend.tentang');
    }

    public function kontak()
    {
        return view('frontend.kontak');
    }
}
