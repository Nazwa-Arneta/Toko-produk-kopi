<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = ['gambar', 'nama_produk', 'kategori', 'harga', 'stok', 'deskripsi'];

    public const KATEGORI = ['Arabica', 'Robusta', 'Liberica', 'Blend'];

    public function getGambarUrlAttribute(): string
    {
        $path = $this->gambar && file_exists(public_path($this->gambar))
            ? $this->gambar
            : 'images/placeholder.jpg';

        return asset($path);
    }

    public function getHargaRpAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /** Ubah teks deskripsi "Label: isi" per baris menjadi array [label => isi]. */
    public function getDeskripsiTerstrukturAttribute(): array
    {
        $hasil = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $this->deskripsi) as $baris) {
            if (str_contains($baris, ':')) {
                [$k, $v] = array_map('trim', explode(':', $baris, 2));
                if ($k !== '' && $v !== '') {
                    $hasil[$k] = $v;
                }
            }
        }
        return $hasil;
    }

    public function getLinkWhatsappAttribute(): string
    {
        return config('toko.wa_link') . '?text=' .
            rawurlencode('Halo Hanover Roasters, saya mau pesan ' . $this->nama_produk);
    }
}
