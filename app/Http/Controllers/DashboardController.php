<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Umkm;
use App\Models\Kategori;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        return view('admin.dashboard', [
            'jumlahUmkm' => Umkm::count(),
            'jumlahProduk' => Produk::count(),
            'jumlahKategori' => Kategori::count(),

            'jumlahDraftNonaktif' => Produk::whereIn(
                'status_publikasi',
                ['draft', 'nonaktif']
            )->count(),

            'namaAdmin' => session('admin_nama'),

            'produkTerbaru' => Produk::with(['kategori'])
                ->latest('created_at')
                ->take(3)
                ->get(),
        ]);
    }
}
