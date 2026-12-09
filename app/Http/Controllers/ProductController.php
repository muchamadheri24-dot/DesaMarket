<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Umkm;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN DAFTAR PRODUK
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $produks = Produk::with(['umkm', 'kategori'])
            ->latest()
            ->get();

        $umkms = Umkm::orderBy('nama_usaha')->get();

        $kategoris = Kategori::where('status_aktif', true)
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.produk.index', compact(
            'produks',
            'umkms',
            'kategoris'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PRODUK
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $umkms = Umkm::orderBy('nama_usaha')->get();

        $kategoris = Kategori::where('status_aktif', true)
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.produk.create', compact(
            'umkms',
            'kategoris'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN PRODUK BARU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'id_umkm' => 'required|exists:umkms,id_umkm',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_produk' => 'required|string|max:150',
            'foto_produk' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga' => 'required|numeric|min:0',
            'deskripsi_singkat' => 'nullable|string|max:255',
            'deskripsi_lengkap' => 'nullable|string',
            'status_publikasi' => 'required|in:draft,aktif,dipublikasikan,nonaktif',
        ]);

        $umkm = Umkm::findOrFail($validated['id_umkm']);
        $kategori = Kategori::findOrFail($validated['id_kategori']);

        if (
            $validated['status_publikasi'] === 'dipublikasikan' &&
            $umkm->status_verifikasi !== 'terverifikasi'
        ) {
            return back()->withInput()->with(
                'error',
                'Produk tidak dapat dipublikasikan karena UMKM belum terverifikasi.'
            );
        }

        if (
            $validated['status_publikasi'] === 'dipublikasikan' &&
            !$kategori->status_aktif
        ) {
            return back()->withInput()->with(
                'error',
                'Produk tidak dapat dipublikasikan karena kategori tidak aktif.'
            );
        }

        if ($request->hasFile('foto_produk')) {
            $validated['foto_produk'] = $request
                ->file('foto_produk')
                ->store('produk', 'public');
        }

        $validated['tanggal_pembaruan'] = now();

        Produk::create($validated);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PRODUK
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $produk = Produk::findOrFail($id);

        $umkms = Umkm::orderBy('nama_usaha')->get();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.edit', compact(
            'produk',
            'umkms',
            'kategoris'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | MEMPERBARUI DATA PRODUK
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'id_umkm' => 'required|exists:umkms,id_umkm',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_produk' => 'required|string|max:150',
            'foto_produk' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga' => 'required|numeric|min:0',
            'deskripsi_singkat' => 'nullable|string|max:255',
            'deskripsi_lengkap' => 'nullable|string',
            'status_publikasi' => 'required|in:draft,aktif,dipublikasikan,nonaktif',
        ]);

        $umkm = Umkm::findOrFail($validated['id_umkm']);
        $kategori = Kategori::findOrFail($validated['id_kategori']);

        if (
            $validated['status_publikasi'] === 'dipublikasikan' &&
            $umkm->status_verifikasi !== 'terverifikasi'
        ) {
            return back()->withInput()->with(
                'error',
                'Produk tidak dapat dipublikasikan karena UMKM belum terverifikasi.'
            );
        }

        if (
            $validated['status_publikasi'] === 'dipublikasikan' &&
            !$kategori->status_aktif
        ) {
            return back()->withInput()->with(
                'error',
                'Produk tidak dapat dipublikasikan karena kategori tidak aktif.'
            );
        }

        if ($request->hasFile('foto_produk')) {

            if ($produk->foto_produk) {
                Storage::disk('public')->delete($produk->foto_produk);
            }

            $validated['foto_produk'] = $request
                ->file('foto_produk')
                ->store('produk', 'public');
        }

        $validated['tanggal_pembaruan'] = now();

        $produk->update($validated);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }


    /*
    |--------------------------------------------------------------------------
    | MENGHAPUS PRODUK
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $produk = Produk::findOrFail($id);

        if ($produk->foto_produk) {
            Storage::disk('public')->delete($produk->foto_produk);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
