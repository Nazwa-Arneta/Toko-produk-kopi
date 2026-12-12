<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $stat = [
            'total_produk'  => Produk::count(),
            'total_kategori' => count(Produk::KATEGORI),
            'stok_habis'    => Produk::where('stok', 0)->count(),
            'stok_menipis'  => Produk::where('stok', '>', 0)->where('stok', '<', 10)->count(),
            'baru_minggu'   => Produk::where('created_at', '>=', now()->startOfWeek())->count(),
        ];
        $aktivitas = ActivityLog::orderByDesc('id')->limit(5)->get();

        return view('admin.dashboard', compact('stat', 'aktivitas'));
    }

    public function aktivitas()
    {
        $logs = ActivityLog::orderByDesc('id')->get();

        return view('admin.aktivitas.index', compact('logs'));
    }
}
