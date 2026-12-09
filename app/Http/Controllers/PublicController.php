<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\InformasiWebsite;
use App\Models\Umkm;

class PublicController extends Controller
{
    // Mengambil produk yang memenuhi syarat tampil publik
    private function produkPublik()
    {
        return Produk::with(['umkm', 'kategori'])
            ->where('status_publikasi', 'dipublikasikan')
            ->whereHas('umkm', function ($query) {
                $query->where('status_verifikasi', 'terverifikasi');
            })
            ->whereHas('kategori', function ($query) {
                $query->where('status_aktif', true);
            });
    }

    // Halaman Beranda
    public function index()
    {
        $informasiWebsite = InformasiWebsite::first();

        $produkTerbaru = $this->produkPublik()
            ->latest('tanggal_pembaruan')
            ->take(8)
            ->get();

        $kategori = Kategori::where('status_aktif', true)
            ->orderByRaw("FIELD(nama_kategori, 'Makanan & Minuman', 'Kerajinan', 'Pertanian', 'Pakaian', 'Lainnya')")
            ->get();

        return view('public.home', compact(
            'produkTerbaru',
            'kategori',
            'informasiWebsite'
        ));
    }

    // Halaman Katalog
    public function katalog(Request $request)
    {
        $informasiWebsite = InformasiWebsite::first();

        $query = $this->produkPublik();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_produk', 'like', "%{$cari}%")
                    ->orWhere('deskripsi_singkat', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $produk = $query->latest('tanggal_pembaruan')
            ->paginate(12)
            ->withQueryString();

        $kategori = Kategori::where('status_aktif', true)
            ->orderByRaw("FIELD(nama_kategori, 'Makanan & Minuman', 'Kerajinan', 'Pertanian', 'Pakaian', 'Lainnya')")
            ->get();

        return view('public.katalog', compact(
            'produk',
            'kategori',
            'informasiWebsite'
        ));
    }

    // Halaman Detail Produk
    public function detail($id)
    {
        $informasiWebsite = InformasiWebsite::first();

        $produk = $this->produkPublik()
            ->where('id_produk', $id)
            ->firstOrFail();

        return view('public.produk.detail', compact(
            'produk',
            'informasiWebsite'
        ));
    }

    // Halaman Direktori UMKM
    public function umkm(Request $request)
    {
        $informasiWebsite = InformasiWebsite::first();

        $query = Umkm::where('status_verifikasi', 'terverifikasi');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_usaha', 'like', "%{$cari}%")
                    ->orWhere('deskripsi_usaha', 'like', "%{$cari}%");
            });
        }

        $daftarUmkm = $query
            ->orderBy('nama_usaha')
            ->paginate(12)
            ->withQueryString();

        return view('public.umkm.index', compact(
            'daftarUmkm',
            'informasiWebsite'
        ));
    }

    // Halaman Tentang DesaMarket
    public function tentang()
    {
        $informasiWebsite = InformasiWebsite::first();

        return view('public.tentang', compact(
            'informasiWebsite'
        ));
    }

    // Halaman Kontak DesaMarket
    public function kontak()
    {
        $informasiWebsite = InformasiWebsite::first();

        return view('public.kontak', compact(
            'informasiWebsite'
        ));
    }
}
