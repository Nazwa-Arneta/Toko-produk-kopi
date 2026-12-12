<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    /** Daftar produk (DataTables). */
    public function index()
    {
        $produk = Produk::orderBy('id_produk')->get();

        return view('admin.produk.index', compact('produk'));
    }

    /** Form tambah. */
    public function create()
    {
        return view('admin.produk.create');
    }

    /** Detail produk (admin). */
    public function show(Produk $produk)
    {
        return view('admin.produk.show', compact('produk'));
    }

    /** Simpan produk baru. */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());

        $data['gambar'] = $this->simpanGambar($request, $data['nama_produk']);
        $produk = Produk::create($data);

        ActivityLog::catat(Auth::user()->username, 'Tambah Produk: ' . $produk->nama_produk);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /** Form edit. */
    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    /** Update produk. */
    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($produk->gambar);
            $data['gambar'] = $this->simpanGambar($request, $data['nama_produk']);
        } else {
            unset($data['gambar']);
        }

        $produk->update($data);

        ActivityLog::catat(Auth::user()->username, 'Edit Produk: ' . $produk->nama_produk);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /** Hapus produk. */
    public function destroy(Produk $produk)
    {
        $nama = $produk->nama_produk;
        $this->hapusGambar($produk->gambar);
        $produk->delete();

        ActivityLog::catat(Auth::user()->username, 'Hapus Produk: ' . $nama);

        return redirect()->route('admin.produk.index')->with('success', 'Produk "' . $nama . '" berhasil dihapus.');
    }

    /** Export laporan PDF. */
    public function exportPdf()
    {
        $produk = Produk::orderBy('id_produk')->get()->map(function ($p) {
            $p->gambar_data = $this->gambarDataUri($p->gambar);
            return $p;
        });

        ActivityLog::catat(Auth::user()->username, 'Export PDF');

        $pdf = Pdf::loadView('admin.produk.pdf', [
            'produk'  => $produk,
            'dicetak' => now()->format('d-m-Y H:i:s') . ' WIB',
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan_produk_hanover_roasters.pdf');
    }

    // ---------------------------------------------------------------- helper

    private function rules(bool $create): array
    {
        return [
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori'    => ['required', 'in:' . implode(',', Produk::KATEGORI)],
            'harga'       => ['required', 'numeric', 'integer', 'gt:0'],
            'stok'        => ['required', 'numeric', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string', 'max:3000'],
            'gambar'      => [$create ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max'      => 'Nama produk maksimal 150 karakter.',
            'kategori.required'    => 'Kategori wajib dipilih.',
            'kategori.in'          => 'Kategori tidak valid.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'harga.integer'        => 'Harga harus berupa bilangan bulat.',
            'harga.gt'             => 'Harga harus lebih besar dari 0.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.numeric'         => 'Stok harus berupa angka.',
            'stok.integer'         => 'Stok harus berupa bilangan bulat.',
            'stok.min'             => 'Stok tidak boleh negatif.',
            'gambar.required'      => 'Gambar produk wajib diunggah.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.mimes'         => 'Gambar harus berformat JPG atau PNG.',
            'gambar.max'           => 'Ukuran gambar maksimal 2MB.',
        ];
    }

    private function simpanGambar(Request $request, string $nama): string
    {
        $file = $request->file('gambar');
        $dir = public_path('images/produk');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $nama = time() . '_' . Str::slug($nama) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $nama);

        return 'images/produk/' . $nama;
    }

    private function hapusGambar(?string $path): void
    {
        if (! $path) {
            return;
        }
        // Hapus foto lama, mau itu masih di uploads/ atau udah di images/
        if (str_starts_with($path, 'uploads/produk/') || str_starts_with($path, 'images/produk/')) {
            if (file_exists(public_path($path))) {
                @unlink(public_path($path));
            }
        }
    }

    /** Gambar -> data URI (kecil) supaya PDF tidak tergantung path absolut OS. */
    private function gambarDataUri(?string $path): ?string
    {
        $full = $path ? public_path($path) : public_path('images/placeholder.jpg');
        if (! file_exists($full)) {
            $full = public_path('images/placeholder.jpg');
        }
        $raw = @file_get_contents($full);
        if ($raw === false) {
            return null;
        }

        if (function_exists('imagecreatefromstring')) {
            $src = @imagecreatefromstring($raw);
            if ($src) {
                $w = imagesx($src);
                $h = imagesy($src);
                $nw = 160;
                $nh = max(1, (int) round($h * $nw / $w));
                $dst = imagecreatetruecolor($nw, $nh);
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
                ob_start();
                imagejpeg($dst, null, 80);
                $raw = ob_get_clean();
                return 'data:image/jpeg;base64,' . base64_encode($raw);
            }
        }

        $mime = str_ends_with(strtolower($full), '.png') ? 'image/png' : 'image/jpeg';
        return "data:{$mime};base64," . base64_encode($raw);
    }
}
