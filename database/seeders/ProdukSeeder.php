<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'aceh.jpg',
                'Aceh Gayo Arabica - 250gr',
                'Arabica',
                85000,
                20,
                'Dataran Tinggi Gayo, Aceh Tengah',
                'Cokelat, karamel, body tebal, asam lembut',
                'Manual brew, V60, French press',
                'Medium',
                'Wet Hulled (Giling Basah)'
            ],
            [
                'toraja.jpg',
                'Toraja Sapan Arabica - 250gr',
                'Arabica',
                95000,
                15,
                'Sapan, Tana Toraja, Sulawesi Selatan',
                'Rempah, kakao, floral ringan, aftertaste panjang',
                'V60, Aeropress, kopi hitam',
                'Medium',
                'Semi Washed'
            ],
            [
                'bali.jpg',
                'Bali Kintamani Arabica - 250gr',
                'Arabica',
                75000,
                25,
                'Kintamani, Bali',
                'Jeruk, citrus segar, manis bersih, body ringan',
                'Pour over, cold brew',
                'Light',
                'Full Washed'
            ],
            [
                'flores.jpg',
                'Flores Bajawa Arabica - 250gr',
                'Arabica',
                80000,
                18,
                'Bajawa, Flores, Nusa Tenggara Timur',
                'Cokelat hitam, tembakau, kacang, sedikit buah',
                'Espresso, moka pot, manual brew',
                'Medium',
                'Natural'
            ],
            [
                'lampung.jpg',
                'Lampung Robusta - 250gr',
                'Robusta',
                45000,
                40,
                'Lampung Barat, Lampung',
                'Pahit tegas, cokelat gelap, kacang, crema tebal',
                'Kopi tubruk, kopi susu, espresso',
                'Dark',
                'Natural'
            ],
            [
                'temanggung.jpg',
                'Temanggung Robusta - 250gr',
                'Robusta',
                50000,
                35,
                'Temanggung, Jawa Tengah',
                'Earthy, rempah, karamel gelap, body penuh',
                'Tubruk, vietnam drip, kopi susu',
                'Dark',
                'Full Washed'
            ],
            [
                'dampit.jpg',
                'Dampit Malang Robusta - 500gr',
                'Robusta',
                85000,
                20,
                'Dampit, Malang, Jawa Timur',
                'Cokelat pekat, kacang panggang, pahit seimbang',
                'Kebutuhan kedai, kopi susu, tubruk',
                'Dark',
                'Semi Washed'
            ],
            [
                'tanjung.jpg',
                'Tanjung Pinang Liberica - 250gr',
                'Liberica',
                110000,
                10,
                'Tanjung Pinang, Kepulauan Riau',
                'Nangka, floral, smoky, aroma khas yang kuat',
                'Manual brew, pecinta rasa unik',
                'Medium',
                'Natural'
            ],
            [
                'jambi.jpg',
                'Jambi Liberica - 250gr',
                'Liberica',
                105000,
                12,
                'Tanjung Jabung, Jambi',
                'Buah tropis, kayu manis, body sedang, manis',
                'V60, French press, kopi hitam',
                'Light',
                'Honey'
            ],
            [
                'house-blend.jpg',
                'House Blend Espresso - 250gr',
                'Blend',
                65000,
                30,
                'Campuran Arabica Gayo dan Robusta Lampung',
                'Cokelat, karamel, crema tebal, pahit seimbang',
                'Espresso, latte, cappuccino',
                'Dark',
                'Natural dan Washed'
            ],
            [
                'kopi-susu.jpg',
                'Blend Kopi Susu - 250gr',
                'Blend',
                60000,
                28,
                'Campuran Robusta Temanggung dan Arabica Flores',
                'Pahit-manis, karamel, tahan dicampur susu',
                'Kopi susu, es kopi susu',
                'Medium',
                'Semi Washed'
            ],
            [
                'filter.jpg',
                'Blend Filter - 250gr',
                'Blend',
                70000,
                22,
                'Campuran Arabica Kintamani dan Arabica Gayo',
                'Citrus lembut, madu, body ringan-sedang',
                'V60, Kalita, drip filter',
                'Light',
                'Washed'
            ],
        ];

        foreach ($data as [$foto, $nama, $kategori, $harga, $stok, $asal, $rasa, $cocok, $sangrai, $proses]) {
            Produk::updateOrCreate(
                ['nama_produk' => $nama],
                [
                    'gambar'    => "images/produk/{$foto}",
                    'kategori'  => $kategori,
                    'harga'     => $harga,
                    'stok'      => $stok,
                    'deskripsi' => "Asal: {$asal}\nKarakter Rasa: {$rasa}\nCocok Untuk: {$cocok}\nLevel Sangrai: {$sangrai}\nProses: {$proses}",
                ]
            );
        }
    }
}
